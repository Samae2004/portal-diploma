<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use App\Models\Project;
use App\Models\User;
use App\Models\ProjectFile;
use Exception;
use Carbon\Carbon;

class ProjectsController extends Controller
{
    /**
     * Display a listing of all projects
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            
            // Base query
            $query = Project::with(['user', 'assignedTeacher', 'teamMembers']);
            
            // Apply filters based on user permissions
            if (!$user->can('projects-view-all') && $user->can('projects-manage')) {
                // User can only see their own projects or projects they're assigned to
                $query->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->orWhere('assigned_teacher_id', $user->id)
                      ->orWhereHas('teamMembers', function ($teamQuery) use ($user) {
                          $teamQuery->where('user_id', $user->id);
                      });
                });
            }
            
            // Search functionality
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'LIKE', "%{$search}%")
                      ->orWhere('description', 'LIKE', "%{$search}%")
                      ->orWhere('status', 'LIKE', "%{$search}%")
                      ->orWhereHas('user', function ($userQuery) use ($search) {
                          $userQuery->where('name', 'LIKE', "%{$search}%");
                      });
                });
            }
            
            // Filter by status
            if ($request->has('status') && !empty($request->status)) {
                $query->where('status', $request->status);
            }
            
            // Filter by assigned teacher
            if ($request->has('teacher_id') && !empty($request->teacher_id)) {
                $query->where('assigned_teacher_id', $request->teacher_id);
            }
            
            // Order by latest first
            $query->orderBy('created_at', 'desc');
            
            // Paginate results
            $projects = $query->paginate(15);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $projects
                ]);
            }
            
            return view('pages.admin.projects.index', compact('projects'));
            
        } catch (Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error fetching projects: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Error fetching projects: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new project
     */
    public function create()
    {
        try {
            $teachers = User::role('teacher')->get();
            $students = User::role('student')->get();
            
            return view('pages.admin.projects.create', compact('teachers', 'students'));
            
        } catch (Exception $e) {
            return back()->with('error', 'Error loading create form: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created project
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'assigned_teacher_id' => 'nullable|exists:users,id',
                'due_date' => 'nullable|date|after:today',
                'status' => 'required|in:draft,active,completed,cancelled',
                'priority' => 'nullable|in:low,medium,high',
                'team_members' => 'nullable|array',
                'team_members.*' => 'exists:users,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = Auth::user();
            
            // Create project
            $project = Project::create([
                'title' => $request->title,
                'description' => $request->description,
                'user_id' => $user->id,
                'assigned_teacher_id' => $request->assigned_teacher_id,
                'due_date' => $request->due_date,
                'status' => $request->status ?? 'draft',
                'priority' => $request->priority ?? 'medium',
                'created_by' => $user->id
            ]);

            // Add team members if provided
            if ($request->has('team_members') && is_array($request->team_members)) {
                $project->teamMembers()->sync($request->team_members);
            }

            return response()->json([
                'success' => true,
                'message' => 'Project created successfully',
                'data' => $project->load(['user', 'assignedTeacher', 'teamMembers'])
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating project: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified project
     */
    public function show($id)
    {
        try {
            $project = Project::with(['user', 'assignedTeacher', 'teamMembers', 'files'])->findOrFail($id);
            
            // Check if user can view this project
            $user = Auth::user();
            if (!$user->can('projects-view-all')) {
                $canView = $project->user_id === $user->id || 
                          $project->assigned_teacher_id === $user->id ||
                          $project->teamMembers->contains('id', $user->id);
                          
                if (!$canView) {
                    abort(403, 'Unauthorized to view this project');
                }
            }
            
            return view('pages.admin.projects.show', compact('project'));
            
        } catch (Exception $e) {
            return back()->with('error', 'Error fetching project details: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified project
     */
    public function edit($id)
    {
        try {
            $project = Project::with(['teamMembers'])->findOrFail($id);
            $teachers = User::role('teacher')->get();
            $students = User::role('student')->get();
            
            return view('pages.admin.projects.edit', compact('project', 'teachers', 'students'));
            
        } catch (Exception $e) {
            return back()->with('error', 'Error loading edit form: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified project
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $project = Project::findOrFail($id);
            
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'assigned_teacher_id' => 'nullable|exists:users,id',
                'due_date' => 'nullable|date',
                'status' => 'required|in:draft,active,completed,cancelled',
                'priority' => 'nullable|in:low,medium,high',
                'team_members' => 'nullable|array',
                'team_members.*' => 'exists:users,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Update project
            $project->update([
                'title' => $request->title,
                'description' => $request->description,
                'assigned_teacher_id' => $request->assigned_teacher_id,
                'due_date' => $request->due_date,
                'status' => $request->status,
                'priority' => $request->priority,
                'updated_by' => Auth::id()
            ]);

            // Update team members
            if ($request->has('team_members')) {
                $project->teamMembers()->sync($request->team_members ?? []);
            }

            return response()->json([
                'success' => true,
                'message' => 'Project updated successfully',
                'data' => $project->load(['user', 'assignedTeacher', 'teamMembers'])
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating project: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified project
     */
    public function destroy($id): JsonResponse
    {
        try {
            $project = Project::findOrFail($id);
            
            // Delete associated files first
            foreach ($project->files as $file) {
                // Delete physical file
                if (Storage::disk('public')->exists($file->file_path)) {
                    Storage::disk('public')->delete($file->file_path);
                }
                $file->delete();
            }
            
            // Delete project
            $project->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Project deleted successfully'
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting project: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display projects pending approval
     */
    public function pendingApproval(Request $request)
    {
        try {
            $query = Project::with(['user', 'assignedTeacher'])
                           ->where('status', 'pending')
                           ->orderBy('created_at', 'asc');
            
            $projects = $query->paginate(15);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $projects
                ]);
            }
            
            return view('pages.admin.projects.pending-approval', compact('projects'));
            
        } catch (Exception $e) {
            return back()->with('error', 'Error fetching pending projects: ' . $e->getMessage());
        }
    }

    /**
     * Approve a project
     */
    public function approve($id): JsonResponse
    {
        try {
            $project = Project::findOrFail($id);
            
            $project->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => Carbon::now()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Project approved successfully'
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error approving project: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject a project
     */
    public function reject(Request $request, $id): JsonResponse
    {
        try {
            $project = Project::findOrFail($id);
            
            $validator = Validator::make($request->all(), [
                'rejection_reason' => 'required|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rejection reason is required',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            $project->update([
                'status' => 'rejected',
                'rejected_by' => Auth::id(),
                'rejected_at' => Carbon::now(),
                'rejection_reason' => $request->rejection_reason
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Project rejected successfully'
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error rejecting project: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display projects for grading
     */
    public function grading(Request $request)
    {
        try {
            $user = Auth::user();
            $query = Project::with(['user', 'assignedTeacher'])
                           ->whereIn('status', ['completed', 'submitted']);
            
            // Teachers can only grade projects assigned to them
            if ($user->hasRole('teacher') && !$user->can('projects-view-all')) {
                $query->where('assigned_teacher_id', $user->id);
            }
            
            $projects = $query->orderBy('created_at', 'desc')->paginate(15);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $projects
                ]);
            }
            
            return view('pages.admin.projects.grading', compact('projects'));
            
        } catch (Exception $e) {
            return back()->with('error', 'Error fetching projects for grading: ' . $e->getMessage());
        }
    }

    /**
     * Grade a project
     */
    public function grade(Request $request, $id): JsonResponse
    {
        try {
            $project = Project::findOrFail($id);
            
            $validator = Validator::make($request->all(), [
                'grade' => 'required|numeric|min:0|max:100',
                'feedback' => 'nullable|string|max:1000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            $project->update([
                'grade' => $request->grade,
                'feedback' => $request->feedback,
                'graded_by' => Auth::id(),
                'graded_at' => Carbon::now(),
                'status' => 'graded'
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Project graded successfully'
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error grading project: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Add team member to project
     */
    public function addTeamMember(Request $request, $id): JsonResponse
    {
        try {
            $project = Project::findOrFail($id);
            
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:users,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid user selected',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            $project->teamMembers()->syncWithoutDetaching([$request->user_id]);
            
            return response()->json([
                'success' => true,
                'message' => 'Team member added successfully'
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error adding team member: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove team member from project
     */
    public function removeTeamMember($id, $userId): JsonResponse
    {
        try {
            $project = Project::findOrFail($id);
            $project->teamMembers()->detach($userId);
            
            return response()->json([
                'success' => true,
                'message' => 'Team member removed successfully'
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error removing team member: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update project progress
     */
    public function updateProgress(Request $request, $id): JsonResponse
    {
        try {
            $project = Project::findOrFail($id);
            
            $validator = Validator::make($request->all(), [
                'progress_percentage' => 'required|numeric|min:0|max:100',
                'progress_notes' => 'nullable|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            $project->update([
                'progress_percentage' => $request->progress_percentage,
                'progress_notes' => $request->progress_notes,
                'last_updated_by' => Auth::id()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Progress updated successfully'
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating progress: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update project status
     */
    public function updateStatus(Request $request, $id): JsonResponse
    {
        try {
            $project = Project::findOrFail($id);
            
            $validator = Validator::make($request->all(), [
                'status' => 'required|in:draft,active,completed,cancelled,pending,approved,rejected,submitted,graded'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid status provided',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            $project->update([
                'status' => $request->status,
                'status_updated_by' => Auth::id(),
                'status_updated_at' => Carbon::now()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully'
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage()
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
            $query = Project::with(['user', 'assignedTeacher']);
            
            // Apply permission filters
            if (!$user->can('projects-view-all')) {
                $query->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->orWhere('assigned_teacher_id', $user->id)
                      ->orWhereHas('teamMembers', function ($teamQuery) use ($user) {
                          $teamQuery->where('user_id', $user->id);
                      });
                });
            }
            
            // Handle DataTables parameters
            $start = $request->get('start', 0);
            $length = $request->get('length', 10);
            $search = $request->get('search.value', '');
            
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'LIKE', "%{$search}%")
                      ->orWhere('description', 'LIKE', "%{$search}%")
                      ->orWhere('status', 'LIKE', "%{$search}%");
                });
            }
            
            $totalRecords = $query->count();
            $projects = $query->skip($start)->take($length)->orderBy('created_at', 'desc')->get();
            
            return response()->json([
                'draw' => intval($request->get('draw', 1)),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $projects
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search projects (AJAX)
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $searchTerm = $request->get('q', '');
            
            $query = Project::with(['user', 'assignedTeacher']);
            
            // Apply permission filters
            if (!$user->can('projects-view-all')) {
                $query->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->orWhere('assigned_teacher_id', $user->id)
                      ->orWhereHas('teamMembers', function ($teamQuery) use ($user) {
                          $teamQuery->where('user_id', $user->id);
                      });
                });
            }
            
            if (!empty($searchTerm)) {
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('title', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('status', 'LIKE', "%{$searchTerm}%");
                });
            }
            
            $projects = $query->orderBy('created_at', 'desc')->limit(20)->get();
            
            return response()->json([
                'success' => true,
                'data' => $projects
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error searching projects: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get project statistics
     */
    public function getStatistics(): JsonResponse
    {
        try {
            $user = Auth::user();
            $query = Project::query();
            
            // Apply permission filters
            if (!$user->can('projects-view-all')) {
                $query->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->orWhere('assigned_teacher_id', $user->id)
                      ->orWhereHas('teamMembers', function ($teamQuery) use ($user) {
                          $teamQuery->where('user_id', $user->id);
                      });
                });
            }
            
            $statistics = [
                'total_projects' => $query->count(),
                'active_projects' => $query->where('status', 'active')->count(),
                'completed_projects' => $query->where('status', 'completed')->count(),
                'pending_approval' => $query->where('status', 'pending')->count(),
                'overdue_projects' => $query->where('due_date', '<', Carbon::now())
                                           ->whereNotIn('status', ['completed', 'cancelled'])
                                           ->count(),
            ];
            
            return response()->json([
                'success' => true,
                'data' => $statistics
            ]);
            
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Teacher-specific projects view
     */
    public function teacherProjects()
    {
        try {
            $user = Auth::user();
            $projects = Project::with(['user', 'teamMembers', 'files'])
                              ->where('assigned_teacher_id', $user->id)
                              ->orderBy('created_at', 'desc')
                              ->paginate(15);
            
            return view('teacher.projects.index', compact('projects'));
            
        } catch (Exception $e) {
            return back()->with('error', 'Error fetching teacher projects: ' . $e->getMessage());
        }
    }

    /**
     * Teacher grading interface
     */
    public function teacherGrading()
    {
        try {
            $user = Auth::user();
            $projects = Project::with(['user', 'teamMembers'])
                              ->where('assigned_teacher_id', $user->id)
                              ->whereIn('status', ['completed', 'submitted'])
                              ->orderBy('created_at', 'desc')
                              ->paginate(15);
            
            return view('teacher.projects.grading', compact('projects'));
            
        } catch (Exception $e) {
            return back()->with('error', 'Error fetching projects for grading: ' . $e->getMessage());
        }
    }

    /**
     * Student-specific projects view
     */
    public function studentProjects()
    {
        try {
            $user = Auth::user();
            $projects = Project::with(['assignedTeacher', 'teamMembers', 'files'])
                              ->where(function ($q) use ($user) {
                                  $q->where('user_id', $user->id)
                                    ->orWhereHas('teamMembers', function ($teamQuery) use ($user) {
                                        $teamQuery->where('user_id', $user->id);
                                    });
                              })
                              ->orderBy('created_at', 'desc')
                              ->paginate(15);
            
            return view('pages.student.projects.index', compact('projects'));
            
        } catch (Exception $e) {
            return back()->with('error', 'Error fetching student projects: ' . $e->getMessage());
        }
    }

    /**
     * Get sidebar data for projects section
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

                    // Add project management items based on permissions
                    if ($user->can('projects-manage') || $user->can('projects-view-all')) {
                        $sidebarData['menuItems'][] = ['name' => 'All Projects', 'route' => 'pages.admin.projects.index', 'icon' => 'fa-list'];
                    }
                    
                    if ($user->can('projects-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Create Project', 'route' => 'pages.admin.projects.create', 'icon' => 'fa-plus'];
                    }
                    
                    if ($user->can('projects-approve')) {
                        $sidebarData['menuItems'][] = ['name' => 'Pending Approvals', 'route' => 'pages.admin.projects.pending-approval', 'icon' => 'fa-clock-o'];
                    }
                    
                    if ($user->can('projects-grade')) {
                        $sidebarData['menuItems'][] = ['name' => 'Project Grading', 'route' => 'pages.admin.projects.grading', 'icon' => 'fa-star'];
                    }
                    
                    if ($user->can('project-files-manage') || $user->can('project-files-view-all')) {
                        $sidebarData['menuItems'][] = ['name' => 'Project Files', 'route' => 'admin.projects.project-files', 'icon' => 'fa-folder-open'];
                    }

                    // Add other content management items
                    if ($user->can('announcements-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Announcements', 'route' => 'admin.announcements', 'icon' => 'fa-bullhorn'];
                    }
                    
                    if ($user->can('events-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Events', 'route' => 'admin.events', 'icon' => 'fa-calendar'];
                    }
                    
                    if ($user->can('forms-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Forms', 'route' => 'admin.forms', 'icon' => 'fa-file'];
                    }
                    
                    if ($user->can('roles-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Roles', 'route' => 'admin.roles', 'icon' => 'fa-user-tag'];
                    }

                } elseif ($user->hasRole('teacher')) {
                    $sidebarData['userRole'] = 'Teacher';
                    $sidebarData['menuItems'] = [
                        ['name' => 'Dashboard', 'route' => 'teacher', 'icon' => 'fa-dashboard']
                    ];

                    // Add project management items for teachers based on permissions
                    if ($user->can('projects-manage') || $user->can('projects-view-all')) {
                        $sidebarData['menuItems'][] = ['name' => 'My Projects', 'route' => 'teacher.projects', 'icon' => 'fa-list'];
                    }
                    
                    if ($user->can('projects-grade')) {
                        $sidebarData['menuItems'][] = ['name' => 'Project Grading', 'route' => 'teacher.grading', 'icon' => 'fa-star'];
                    }
                    
                    if ($user->can('project-files-manage') || $user->can('project-files-view-all')) {
                        $sidebarData['menuItems'][] = ['name' => 'Project Files', 'route' => 'admin.projects.project-files', 'icon' => 'fa-folder-open'];
                    }

                    // Add other content management items for teachers
                    if ($user->can('announcements-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Announcements', 'route' => 'admin.announcements', 'icon' => 'fa-bullhorn'];
                    }
                    
                    if ($user->can('events-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Events', 'route' => 'admin.events', 'icon' => 'fa-calendar'];
                    }
                    
                    if ($user->can('forms-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Forms', 'route' => 'admin.forms', 'icon' => 'fa-file'];
                    }

                } elseif ($user->hasRole('student')) {
                    $sidebarData['userRole'] = 'Student';
                    $sidebarData['menuItems'] = [
                        ['name' => 'Dashboard', 'route' => 'student.dashboard', 'icon' => 'fa-dashboard']
                    ];
                    
                    // Students can view their own projects
                    $sidebarData['menuItems'][] = ['name' => 'My Projects', 'route' => 'student.projects', 'icon' => 'fa-list'];
                    
                    // Students can view project files if they have permission
                    if ($user->can('project-files-view-all')) {
                        $sidebarData['menuItems'][] = ['name' => 'Project Files', 'route' => 'student.project-files', 'icon' => 'fa-folder-open'];
                    }
                }
            }
        }

        return $sidebarData;
    }
}