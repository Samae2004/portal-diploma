<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use App\Models\ProjectFile;
use App\Models\Project;
use Exception;

class ProjectFilesController extends Controller
{
    /**
     * Display a listing of all project files
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            
            // Base query
            $query = ProjectFile::with(['project', 'uploadedBy']);
            
            // Apply filters based on user permissions
            if (!$user->can('project-files-view-all') && $user->can('project-files-manage')) {
                // User can only see files from projects they're involved in
                $query->whereHas('project', function ($projectQuery) use ($user) {
                    $projectQuery->where(function ($q) use ($user) {
                        $q->where('user_id', $user->id)
                          ->orWhere('assigned_teacher_id', $user->id)
                          ->orWhereHas('teamMembers', function ($teamQuery) use ($user) {
                              $teamQuery->where('user_id', $user->id);
                          });
                    });
                });
            }
            
            // Search functionality
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('original_name', 'LIKE', "%{$search}%")
                      ->orWhere('description', 'LIKE', "%{$search}%")
                      ->orWhereHas('project', function ($projectQuery) use ($search) {
                          $projectQuery->where('title', 'LIKE', "%{$search}%");
                      });
                });
            }
            
            // Filter by file type
            if ($request->has('file_type') && !empty($request->file_type)) {
                $query->where('file_type', $request->file_type);
            }
            
            // Filter by project
            if ($request->has('project_id') && !empty($request->project_id)) {
                $query->where('project_id', $request->project_id);
            }
            
            // Order by latest first
            $query->orderBy('created_at', 'desc');
            
            // Paginate results
            $files = $query->paginate(15);
            
            // Get available projects for filter dropdown
            $projects = Project::select('id', 'title')
                              ->when(!$user->can('project-files-view-all'), function ($projectQuery) use ($user) {
                                  $projectQuery->where(function ($q) use ($user) {
                                      $q->where('user_id', $user->id)
                                        ->orWhere('assigned_teacher_id', $user->id)
                                        ->orWhereHas('teamMembers', function ($teamQuery) use ($user) {
                                            $teamQuery->where('user_id', $user->id);
                                        });
                                  });
                              })
                              ->orderBy('title')
                              ->get();
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $files,
                    'projects' => $projects
                ]);
            }
            
            return view('pages.admin.project-files.index', compact('files', 'projects'));
            
        } catch (Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error fetching project files: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Error fetching project files: ' . $e->getMessage());
        }
    }

    /**
     * Show specific project file
     */
    public function show($id)
    {
        try {
            $file = ProjectFile::with(['project', 'uploadedBy'])->findOrFail($id);
            
            // Check if user can view this file
            $user = Auth::user();
            if (!$user->can('project-files-view-all')) {
                $canView = $file->project->user_id === $user->id || 
                          $file->project->assigned_teacher_id === $user->id ||
                          $file->project->teamMembers->contains('id', $user->id) ||
                          $file->uploaded_by === $user->id;
                          
                if (!$canView) {
                    abort(403, 'Unauthorized to view this file');
                }
            }
            
            return view('pages.admin.project-files.show', compact('file'));
            
        } catch (Exception $e) {
            return back()->with('error', 'Error fetching file details: ' . $e->getMessage());
        }
    }

    /**
     * Upload a new project file
     */
    public function upload(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'file' => 'required|file|max:10240', // 10MB max
                'project_id' => 'required|exists:projects,id',
                'description' => 'nullable|string|max:500',
                'file_type' => 'nullable|string|max:50'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Check if user can upload to this project
            $user = Auth::user();
            $project = Project::findOrFail($request->project_id);
            
            if (!$user->can('project-files-manage')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to upload files'
                ], 403);
            }
            
            // Check if user has access to this project
            if (!$user->can('project-files-view-all')) {
                $hasAccess = $project->user_id === $user->id || 
                           $project->assigned_teacher_id === $user->id ||
                           $project->teamMembers->contains('id', $user->id);
                           
                if (!$hasAccess) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized to upload files to this project'
                    ], 403);
                }
            }

            $uploadedFile = $request->file('file');
            
            // Generate unique filename
            $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
            
            // Store file
            $filePath = $uploadedFile->storeAs('project-files', $fileName, 'public');
            
            // Create database record
            $projectFile = ProjectFile::create([
                'project_id' => $request->project_id,
                'original_name' => $uploadedFile->getClientOriginalName(),
                'file_name' => $fileName,
                'file_path' => $filePath,
                'file_size' => $uploadedFile->getSize(),
                'file_type' => $request->file_type ?? $uploadedFile->getClientOriginalExtension(),
                'mime_type' => $uploadedFile->getMimeType(),
                'description' => $request->description,
                'uploaded_by' => $user->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully',
                'data' => $projectFile->load(['project', 'uploadedBy'])
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading file: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download a project file
     */
    public function download($id)
    {
        try {
            $file = ProjectFile::with(['project'])->findOrFail($id);
            
            // Check if user can download this file
            $user = Auth::user();
            if (!$user->can('project-files-view-all')) {
                $canDownload = $file->project->user_id === $user->id || 
                              $file->project->assigned_teacher_id === $user->id ||
                              $file->project->teamMembers->contains('id', $user->id) ||
                              $file->uploaded_by === $user->id;
                              
                if (!$canDownload) {
                    abort(403, 'Unauthorized to download this file');
                }
            }
            
            $filePath = storage_path('app/public/' . $file->file_path);
            
            if (!file_exists($filePath)) {
                return back()->with('error', 'File not found on server');
            }
            
            // Update download count (if you have this field)
            $file->increment('download_count');
            
            return response()->download($filePath, $file->original_name);
            
        } catch (Exception $e) {
            return back()->with('error', 'Error downloading file: ' . $e->getMessage());
        }
    }

    /**
     * Delete a project file
     */
    public function destroy($id): JsonResponse
    {
        try {
            $file = ProjectFile::with(['project'])->findOrFail($id);
            
            // Check if user can delete this file
            $user = Auth::user();
            if (!$user->can('project-files-manage')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to delete files'
                ], 403);
            }
            
            // Additional check for file ownership or project access
            if (!$user->can('project-files-view-all')) {
                $canDelete = $file->uploaded_by === $user->id ||
                           $file->project->user_id === $user->id ||
                           $file->project->assigned_teacher_id === $user->id;
                           
                if (!$canDelete) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized to delete this file'
                    ], 403);
                }
            }
            
            // Delete physical file
            if (Storage::disk('public')->exists($file->file_path)) {
                Storage::disk('public')->delete($file->file_path);
            }
            
            // Delete database record
            $file->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'File deleted successfully'
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting file: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get files by project
     */
    public function getByProject($projectId)
    {
        try {
            $project = Project::findOrFail($projectId);
            $user = Auth::user();
            
            // Check if user can access this project's files
            if (!$user->can('project-files-view-all')) {
                $hasAccess = $project->user_id === $user->id || 
                           $project->assigned_teacher_id === $user->id ||
                           $project->teamMembers->contains('id', $user->id);
                           
                if (!$hasAccess) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized to view this project\'s files'
                    ], 403);
                }
            }
            
            $files = ProjectFile::where('project_id', $projectId)
                               ->with(['uploadedBy'])
                               ->orderBy('created_at', 'desc')
                               ->get();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'project' => $project,
                    'files' => $files
                ]
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching project files: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get data for DataTables (AJAX)
     */
    public function getData(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $query = ProjectFile::with(['project', 'uploadedBy']);
            
            // Apply permission filters
            if (!$user->can('project-files-view-all')) {
                $query->whereHas('project', function ($projectQuery) use ($user) {
                    $projectQuery->where(function ($q) use ($user) {
                        $q->where('user_id', $user->id)
                          ->orWhere('assigned_teacher_id', $user->id)
                          ->orWhereHas('teamMembers', function ($teamQuery) use ($user) {
                              $teamQuery->where('user_id', $user->id);
                          });
                    });
                });
            }
            
            // Handle DataTables parameters
            $start = $request->get('start', 0);
            $length = $request->get('length', 10);
            $search = $request->get('search.value', '');
            
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('original_name', 'LIKE', "%{$search}%")
                      ->orWhere('description', 'LIKE', "%{$search}%")
                      ->orWhereHas('project', function ($projectQuery) use ($search) {
                          $projectQuery->where('title', 'LIKE', "%{$search}%");
                      });
                });
            }
            
            $totalRecords = $query->count();
            $files = $query->skip($start)->take($length)->orderBy('created_at', 'desc')->get();
            
            return response()->json([
                'draw' => intval($request->get('draw', 1)),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $files
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search files (AJAX)
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $searchTerm = $request->get('q', '');
            
            $query = ProjectFile::with(['project', 'uploadedBy']);
            
            // Apply permission filters
            if (!$user->can('project-files-view-all')) {
                $query->whereHas('project', function ($projectQuery) use ($user) {
                    $projectQuery->where(function ($q) use ($user) {
                        $q->where('user_id', $user->id)
                          ->orWhere('assigned_teacher_id', $user->id)
                          ->orWhereHas('teamMembers', function ($teamQuery) use ($user) {
                              $teamQuery->where('user_id', $user->id);
                          });
                    });
                });
            }
            
            if (!empty($searchTerm)) {
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('original_name', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                      ->orWhereHas('project', function ($projectQuery) use ($searchTerm) {
                          $projectQuery->where('title', 'LIKE', "%{$searchTerm}%");
                      });
                });
            }
            
            $files = $query->orderBy('created_at', 'desc')->limit(20)->get();
            
            return response()->json([
                'success' => true,
                'data' => $files
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error searching files: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available file types
     */
    public function getFileTypes(): JsonResponse
    {
        try {
            $user = Auth::user();
            $query = ProjectFile::select('file_type')->distinct();
            
            // Apply permission filters
            if (!$user->can('project-files-view-all')) {
                $query->whereHas('project', function ($projectQuery) use ($user) {
                    $projectQuery->where(function ($q) use ($user) {
                        $q->where('user_id', $user->id)
                          ->orWhere('assigned_teacher_id', $user->id)
                          ->orWhereHas('teamMembers', function ($teamQuery) use ($user) {
                              $teamQuery->where('user_id', $user->id);
                          });
                    });
                });
            }
            
            $fileTypes = $query->whereNotNull('file_type')
                              ->pluck('file_type')
                              ->sort()
                              ->values();
            
            return response()->json([
                'success' => true,
                'data' => $fileTypes
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching file types: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Student-specific files view
     */
    public function studentFiles()
    {
        try {
            $user = Auth::user();
            
            // Get files from projects the student is involved in
            $files = ProjectFile::with(['project', 'uploadedBy'])
                               ->whereHas('project', function ($projectQuery) use ($user) {
                                   $projectQuery->where(function ($q) use ($user) {
                                       $q->where('user_id', $user->id)
                                         ->orWhereHas('teamMembers', function ($teamQuery) use ($user) {
                                             $teamQuery->where('user_id', $user->id);
                                         });
                                   });
                               })
                               ->orderBy('created_at', 'desc')
                               ->paginate(15);
            
            return view('student.projects.project-files', compact('files'));
            
        } catch (Exception $e) {
            return back()->with('error', 'Error fetching student files: ' . $e->getMessage());
        }
    }

    /**
     * Get sidebar data for project files section
     */
    public function getSidebarData()
    {
        $user = Auth::user();
        $sidebarData = [
            'userName' => $user->name ?? 'Guest',
            'userRole' => 'No Role',
            'menuItems' => []
        ];

        if ($user) {
            // Check for role
            if (method_exists($user, 'getRoleNames') && $user->getRoleNames()->count() > 0) {
                $sidebarData['userRole'] = ucfirst($user->getRoleNames()->first());
            } elseif (method_exists($user, 'hasRole')) {
                if ($user->hasRole('admin')) {
                    $sidebarData['userRole'] = 'Admin';
                    $sidebarData['menuItems'] = [
                        ['name' => 'Dashboard', 'route' => 'pages.admin.dashboard', 'icon' => 'fa-dashboard']
                    ];

                    // Add project files management if user has permission
                    if ($user->can('project-files-manage') || $user->can('project-files-view-all')) {
                        $sidebarData['menuItems'][] = ['name' => 'Project Files', 'route' => 'pages.admin.project-files.index', 'icon' => 'fa-folder'];
                    }
                    
                    // Add project management items based on permissions
                    if ($user->can('projects-manage') || $user->can('projects-view-all')) {
                        $sidebarData['menuItems'][] = ['name' => 'All Projects', 'route' => 'pages.admin.projects.index', 'icon' => 'fa-list'];
                    }
                    
                    // Add other content management items
                    if ($user->can('announcements-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Announcements', 'route' => 'pages.admin.announcements', 'icon' => 'fa-bullhorn'];
                    }
                    
                    if ($user->can('events-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Events', 'route' => 'pages.admin.events', 'icon' => 'fa-calendar'];
                    }
                    
                    if ($user->can('forms-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Forms', 'route' => 'pages.admin.forms', 'icon' => 'fa-file'];
                    }
                    
                    if ($user->can('roles-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Roles', 'route' => 'pages.admin.roles', 'icon' => 'fa-user-tag'];
                    }

                } elseif ($user->hasRole('teacher')) {
                    $sidebarData['userRole'] = 'Teacher';
                    $sidebarData['menuItems'] = [
                        ['name' => 'Dashboard', 'route' => 'teacher', 'icon' => 'fa-dashboard']
                    ];

                    // Add project files for teachers with permissions
                    if ($user->can('project-files-manage') || $user->can('project-files-view-all')) {
                        $sidebarData['menuItems'][] = ['name' => 'Project Files', 'route' => 'pages.admin.project-files.index', 'icon' => 'fa-folder'];
                    }
                    
                    // Add project management for teachers
                    if ($user->can('projects-manage') || $user->can('projects-view-all')) {
                        $sidebarData['menuItems'][] = ['name' => 'My Projects', 'route' => 'teacher.projects', 'icon' => 'fa-list'];
                    }

                    // Add other content management items for teachers
                    if ($user->can('announcements-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Announcements', 'route' => 'pages.admin.announcements', 'icon' => 'fa-bullhorn'];
                    }
                    
                    if ($user->can('events-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Events', 'route' => 'pages.admin.events', 'icon' => 'fa-calendar'];
                    }
                    
                    if ($user->can('forms-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Forms', 'route' => 'pages.admin.forms', 'icon' => 'fa-file'];
                    }

                } elseif ($user->hasRole('student')) {
                    $sidebarData['userRole'] = 'Student';
                    $sidebarData['menuItems'] = [
                        ['name' => 'Dashboard', 'route' => 'student.dashboard', 'icon' => 'fa-dashboard']
                    ];
                    
                    // Students can view their own projects
                    $sidebarData['menuItems'][] = ['name' => 'My Projects', 'route' => 'student.projects', 'icon' => 'fa-list'];
                    
                    // Students can view project files they have access to
                    $sidebarData['menuItems'][] = ['name' => 'Project Files', 'route' => 'student.project-files', 'icon' => 'fa-folder'];
                }
            }
        }

        return $sidebarData;
    }
}