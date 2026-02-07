<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TeacherSubject;

class StudentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $student = $user->student; // Assuming User has a student relationship

        if (!$student) {
            // Handle case where user is not a student
            return view('pages.student.dashboard.index', ['user' => $user, 'classrooms' => collect(), 'announcements' => collect(), 'events' => collect(), 'notifications' => collect()]);
        }

        // Get the student's section
        $section = $student->section;

        if (!$section) {
            return view('pages.student.dashboard.index', ['user' => $user, 'classrooms' => collect(), 'announcements' => collect(), 'events' => collect()]);
        }

        // Get all classrooms for the student's section
        $classrooms = TeacherSubject::with(['subject', 'teacher'])
            ->where('section_id', $section->id)
            ->get();

        // Fetch latest announcements and events
        $announcements = \App\Models\Announcement::latest()->get(); // Limit to 5 for dashboard
        $events = \App\Models\Event::latest()->get();
        $forms = \App\Models\Form::where('audience', 'student')->latest()->get();
        $notifications = auth()->user()->notifications()->latest()->take(5)->get();

        return view('pages.student.dashboard.index', compact('user', 'classrooms', 'announcements', 'events', 'forms', 'notifications'));
    }

    public function showClassroom($id)
    {
        $user = auth()->user();
        $student = $user->student;

        if (!$student) {
            abort(403, 'Unauthorized');
        }

        // Get the classroom, but only if it's in the student's section
        $classroom = TeacherSubject::with(['subject', 'teacher', 'section', 'projects'])
            ->where('id', $id)
            ->where('section_id', $student->section_id)
            ->firstOrFail();

        // Mark the invitation notification as read
        $notification = $user->notifications()
            ->where('type', 'App\\Notifications\\ClassroomInvitationNotification')
            ->where('data->classroom_id', $id)
            ->first();

        if ($notification && is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        return view('pages.student.classroom.show', compact('classroom'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Join a classroom by marking the invitation notification as read
     */
    public function joinClassroom($id)
    {
        $user = auth()->user();
        $student = $user->student;

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Find the classroom invitation notification
        $notification = $user->notifications()
            ->where('type', 'App\\Notifications\\ClassroomInvitationNotification')
            ->where('data->classroom_id', $id)
            ->first();

        if (!$notification) {
            return response()->json(['success' => false, 'message' => 'Invitation not found'], 404);
        }

        // Mark as read if not already read
        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }

        return response()->json(['success' => true, 'message' => 'Successfully joined the classroom']);
    }

    /**
     * Get notifications for the authenticated user (AJAX endpoint)
     */
    public function getNotifications()
    {
        $user = auth()->user();

        // Get recent notifications (last 10)
        $notifications = $user->notifications()
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($notification) {
                return [
                    'title' => 'Classroom Invitation',
                    'message' => $notification->data['message'] ?? 'You have a new notification',
                    'time' => $notification->created_at->diffForHumans(),
                    'classroom_id' => $notification->data['classroom_id'] ?? null,
                    'read' => !is_null($notification->read_at),
                ];
            });

        return response()->json(['notifications' => $notifications]);
    }

    /**
     * Get the count of unread notifications for the authenticated user
     */
    public function getNotificationCount()
    {
        $user = auth()->user();

        $count = $user->notifications()->whereNull('read_at')->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Show a specific project for the student
     */
    public function showProject($id)
    {
        $user = auth()->user();
        $student = $user->student;

        if (!$student) {
            abort(403, 'Unauthorized');
        }

        // Get the project with its classroom and files
        $project = \App\Models\Project::with(['teacherSubject', 'files.uploadedBy'])
            ->where('id', $id)
            ->whereHas('teacherSubject', function ($query) use ($student) {
                $query->where('section_id', $student->section_id);
            })
            ->firstOrFail();

        return view('pages.student.projects.show', compact('project'));
    }

    /**
     * Upload a file to a project
     */
    public function uploadFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx,pptx,zip,png,jpg,jpeg|max:10240',
        ]);

        $user = auth()->user();
        $student = $user->student;

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Verify the project belongs to a classroom the student can access
        $project = \App\Models\Project::where('id', $id)
            ->whereHas('teacherSubject', function ($query) use ($student) {
                $query->where('section_id', $student->section_id);
            })
            ->firstOrFail();

        try {
            $path = $request->file('file')->store('project_files', 'public');

            $project->files()->create([
                'file_path' => $path,
                'uploaded_by' => $user->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully',
                'file' => basename($path)
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Upload failed'], 500);
        }
    }

    /**
     * Handle chunked file upload
     */
    public function uploadFileChunk(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file',
            'chunk_number' => 'required|integer|min:0',
            'total_chunks' => 'required|integer|min:1',
            'upload_id' => 'required|string',
            'original_filename' => 'required|string',
        ]);

        $user = auth()->user();
        $student = $user->student;

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Verify the project belongs to a classroom the student can access
        $project = \App\Models\Project::where('id', $id)
            ->whereHas('teacherSubject', function ($query) use ($student) {
                $query->where('section_id', $student->section_id);
            })
            ->firstOrFail();

        $uploadId = $request->upload_id;
        $chunkNumber = $request->chunk_number;
        $totalChunks = $request->total_chunks;
        $originalFilename = $request->original_filename;

        // Create temp directory for chunks
        $tempDir = storage_path('app/temp_uploads/' . $uploadId);
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        // Save chunk
        $chunkPath = $tempDir . '/chunk_' . $chunkNumber;
        $request->file('file')->move($tempDir, 'chunk_' . $chunkNumber);

        // Check if all chunks are uploaded
        $uploadedChunks = 0;
        for ($i = 0; $i < $totalChunks; $i++) {
            if (file_exists($tempDir . '/chunk_' . $i)) {
                $uploadedChunks++;
            }
        }

        if ($uploadedChunks === $totalChunks) {
            // All chunks uploaded, combine them
            return $this->combineChunks($tempDir, $totalChunks, $originalFilename, $project, $user);
        }

        return response()->json([
            'success' => true,
            'message' => 'Chunk ' . ($chunkNumber + 1) . ' of ' . $totalChunks . ' uploaded'
        ]);
    }

    /**
     * Finalize chunked upload
     */
    public function finalizeChunkedUpload(Request $request, $id)
    {
        $request->validate([
            'upload_id' => 'required|string',
            'finalize' => 'required',
        ]);

        $user = auth()->user();
        $student = $user->student;

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Verify the project belongs to a classroom the student can access
        $project = \App\Models\Project::where('id', $id)
            ->whereHas('teacherSubject', function ($query) use ($student) {
                $query->where('section_id', $student->section_id);
            })
            ->firstOrFail();

        $uploadId = $request->upload_id;
        $tempDir = storage_path('app/temp_uploads/' . $uploadId);

        if (!file_exists($tempDir)) {
            return response()->json(['success' => false, 'message' => 'Upload session not found'], 404);
        }

        // Find the combined file
        $files = glob($tempDir . '/combined_*');
        if (empty($files)) {
            return response()->json(['success' => false, 'message' => 'Combined file not found'], 404);
        }

        $combinedFile = $files[0];
        $originalFilename = str_replace('combined_', '', basename($combinedFile));

        // Move to final location
        $finalPath = 'project_files/' . uniqid() . '_' . $originalFilename;
        $fullFinalPath = storage_path('app/public/' . $finalPath);

        if (!file_exists(dirname($fullFinalPath))) {
            mkdir(dirname($fullFinalPath), 0755, true);
        }

        rename($combinedFile, $fullFinalPath);

        // Clean up temp directory
        $this->cleanupTempFiles($tempDir);

        // Save to database
        $project->files()->create([
            'file_path' => $finalPath,
            'uploaded_by' => $user->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'File uploaded successfully',
            'file' => $originalFilename
        ]);
    }

    /**
     * Combine uploaded chunks into a single file
     */
    private function combineChunks($tempDir, $totalChunks, $originalFilename, $project, $user)
    {
        $combinedPath = $tempDir . '/combined_' . $originalFilename;

        $combinedFile = fopen($combinedPath, 'wb');
        if (!$combinedFile) {
            return response()->json(['success' => false, 'message' => 'Failed to create combined file'], 500);
        }

        for ($i = 0; $i < $totalChunks; $i++) {
            $chunkPath = $tempDir . '/chunk_' . $i;
            if (!file_exists($chunkPath)) {
                fclose($combinedFile);
                return response()->json(['success' => false, 'message' => 'Missing chunk ' . $i], 400);
            }

            $chunk = fopen($chunkPath, 'rb');
            while (!feof($chunk)) {
                fwrite($combinedFile, fread($chunk, 8192));
            }
            fclose($chunk);
        }

        fclose($combinedFile);

        return response()->json([
            'success' => true,
            'message' => 'All chunks combined successfully'
        ]);
    }

    /**
     * Clean up temporary files
     */
    private function cleanupTempFiles($tempDir)
    {
        if (file_exists($tempDir)) {
            $files = glob($tempDir . '/*');
            foreach ($files as $file) {
                unlink($file);
            }
            rmdir($tempDir);
        }
    }

    /**
     * Track clicks on announcements and events
     */
    public function trackClick(Request $request)
    {
        $request->validate([
            'type' => 'required|in:announcement,event',
            'id' => 'required|integer',
        ]);

        $user = auth()->user();
        $student = $user->student;

        \Log::info('Track click called for user ' . $user->id . ' type ' . $request->type . ' id ' . $request->id);

        if (!$student) {
            \Log::info('User ' . $user->id . ' is not a student');
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            // Create or update click record using polymorphic relation
            $click = \App\Models\AnnouncementEventClick::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'clickable_type' => $request->type === 'announcement' ? \App\Models\Announcement::class : \App\Models\Event::class,
                    'clickable_id' => $request->id,
                ],
                [
                    'clicked_at' => now(),
                ]
            );

            // Also store in the dedicated views tables with user names
            if ($request->type === 'announcement') {
                \App\Models\AnnouncementView::create([
                    'announcement_id' => $request->id,
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_email' => $user->email,
                    'viewed_at' => now(),
                ]);
            } elseif ($request->type === 'event') {
                \App\Models\EventView::create([
                    'event_id' => $request->id,
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_email' => $user->email,
                    'viewed_at' => now(),
                ]);
            }

            \Log::info('Click tracked successfully for user ' . $user->id . ', click id: ' . $click->id);

            return response()->json(['success' => true, 'message' => 'Click tracked successfully']);
        } catch (\Exception $e) {
            \Log::error('Failed to track click for user ' . $user->id . ': ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to track click'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
