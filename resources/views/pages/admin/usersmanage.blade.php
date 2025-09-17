@extends('pages.admin.layout')

@section('custom-css')

<style>


/* Custom scrollbar styling (optional) */
.table-responsive-sm::-webkit-scrollbar {
    width: 8px;
}

.table-responsive-sm::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-responsive-sm::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}

.table-responsive-sm::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>
@endsection

@section('content')


    {{--1 Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
                
                <h2>User Management</h2>
            </div>
        </div>
    </div>
    {{-- end of Title --}}
    

    
    {{--2 Dashboard Stats --}}
    <div class="row column1">
        <div class="col-md-6 col-lg-3">
            <div class="full counter_section margin_bottom_30">
                <div class="couter_icon">
                    <div>
                        <i class="fa fa-users yellow_color"></i>
                    </div>
                </div>
                <div class="counter_no">
                    <div>
                        <p class="total_no">{{ $totalUsers }}</p>
                        <p class="head_couter">Total Users</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="full counter_section margin_bottom_30">
                <div class="couter_icon">
                    <div>
                        <i class="fa fa-user blue1_color"></i>
                    </div>
                </div>
                <div class="counter_no">
                    <div>
                       <p class="total_no">{{ $adminCount }}</p> 
                        <p class="head_couter">Admins</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="full counter_section margin_bottom_30">
                <div class="couter_icon">
                    <div>
                        <i class="fa fa-user green_color"></i>
                    </div>
                </div>
                <div class="counter_no">
                    <div>
                       <p class="total_no">{{ $teacherCount }}</p>
                        <p class="head_couter">Teachers</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="full counter_section margin_bottom_30">
                <div class="couter_icon">
                    <div>
                        <i class="fa fa-graduation-cap red_color"></i>
                    </div>
                </div>
                <div class="counter_no">
                    <div>
                        <p class="total_no">{{ $studentCount }}</p>
                        <p class="head_couter">Students</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End of Dashboard Stats --}}








    {{--4 Recent Users --}}
<div class="row column1">
    <div class="col-md-12">
        <div class="white_shd full margin_bottom_30">
            <div class="full graph_head">
                <div class="heading1 margin_0">
                    <h2>Recent Users</h2>
                </div>
            </div>
            <div class="full price_table padding_infor_info">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Option 1: Scrollable table container with fixed height -->
                        <div class="table-responsive-sm" style="max-height: 400px; overflow-y: auto; border: 1px solid #dee2e6;">
                            <table class="table table-striped projects mb-0">
                                <thead class="thead-dark" style="position: sticky; top: 0; z-index: 10;">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Created</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentUsers as $recentUser)
                                    <tr>
                                        <td>{{ $recentUser->name }}</td>
                                        <td>{{ $recentUser->email }}</td>
                                        <td>
                                            @if($recentUser->roles->count() > 0)
                                                <span class="badge badge-primary">{{ ucfirst($recentUser->roles->first()->name) }}</span>
                                            @else
                                                <span class="badge badge-secondary">No Role</span>
                                            @endif
                                        </td>
                                        <td>{{ $recentUser->created_at->format('M d, Y') }}</td>
                                        <td>
                                          <a href="{{ route('pages.admin.usersmanage', ['edit_user' => $recentUser->id]) }}"
                                                class="btn btn-warning btn-sm"
                                                onclick="event.preventDefault(); openEditModal({{ $recentUser->id }});">
                                                    <i class="fa fa-edit"></i>
                                          </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    {{-- End of Recent Users --}}



   {{--5 Edit User Form (Modal )--}}
    @if(isset($user))
    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" role="dialog" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" style="max-width: 80%;" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User: {{ $user->name }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span> 
                    </button>
                </div>
                <div class="modal-body">
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <!-- BEGIN: Original Form -->
             <form action="{{ route('pages.admin.users.update', $user->id) }}" method="POST" class="p-4">
                        @csrf
                        @method('PUT')
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            {{-- Name Field --}}
                                            <div class="form-group mb-3">
                                                <label for="name" class="form-label">Name</label>
                                                <input type="text" class="form-control" id="name" name="name" 
                                                    value="{{ old('name', $user->name) }}" required autocomplete>
                                                @error('name')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Email Field --}}
                                            <div class="form-group mb-3">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" class="form-control" id="email" name="email" 
                                                    value="{{ old('email', $user->email) }}" required autcomplete>
                                                @error('email')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Role Field --}}
                                            <div class="form-group mb-4">
                                                <label for="role" class="form-label">Role</label>
                                                <select class="form-control" id="role" name="role" required onchange="updatePermissionsByRole()">
                                                    <option value="">Select Role</option>
                                                    @php
                                                        $currentRole = '';
                                                        if ($user->roles && $user->roles->count() > 0) {
                                                            $currentRole = $user->roles->first()->name;
                                                        }
                                                        $currentRole = old('role', $currentRole);
                                                    @endphp
                                                    <option value="admin" {{ $currentRole == 'admin' ? 'selected' : '' }}>
                                                        👨‍💼 Admin
                                                    </option>
                                                    <option value="teacher" {{ $currentRole == 'teacher' ? 'selected' : '' }}>
                                                        👩‍🏫 Teacher
                                                    </option>
                                                    <option value="student" {{ $currentRole == 'student' ? 'selected' : '' }}>
                                                        👨‍🎓 Student
                                                    </option>
                                                </select>
                                                @error('role')
                                                    <div class="text-danger small">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Role Description --}}
                                            <div class="alert alert-info" id="roleDescription" style="font-size: 20px;">
                                                <strong style="font-size: 20px;">Default Role Permissions:</strong>
                                                <div id="rolePermissionsList" style="font-size: 20px;"></div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            {{-- Custom Permissions --}}
                                            <div class="form-group mb-4">
                                                <label class="form-label" style="font-size: 16px;">
                                                    <i class="fas fa-key"></i> Custom Permissions
                                                    <small class="text-muted" style="font-size: 14px;">(Override role-based permissions)</small>
                                                </label>
                                                @php
                                                    $userPermissions = [];
                                                    if ($user->permissions && $user->permissions->count() > 0) {
                                                        $userPermissions = $user->permissions->pluck('name')->toArray();
                                                    }
                                                @endphp
                                                
                                                <div class="row">
                                                    {{-- User Management Permissions --}}
                                                    <div class="col-md-6 mb-3">
                                                        <h6 class="text-primary" style="font-size: 15px;">👥 User Management</h6>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="users-manage" id="users-manage"
                                                                {{ in_array('users-manage', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="users-manage" style="font-size: 14px;">users-manage</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="users-view-all" id="users-view-all"
                                                                {{ in_array('users-view-all', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="users-view-all" style="font-size: 14px;">users-view-all</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="users-assign-roles" id="users-assign-roles"
                                                                {{ in_array('users-assign-roles', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="users-assign-roles" style="font-size: 14px;">users-assign-roles</label>
                                                        </div>
                                                        
                                                    </div>

                                                    {{-- Project Management Permissions --}}
                                                    <div class="col-md-6 mb-3">
                                                        <h6 class="text-success" style="font-size: 15px;">📚 Project Management</h6>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="projects-view-all" id="projects-view-all"
                                                                {{ in_array('projects-view-all', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="projects-view-all" style="font-size: 14px;">projects-view-all</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="projects-manage" id="projects-manage"
                                                                {{ in_array('projects-manage', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="projects-manage" style="font-size: 14px;">projects-manage</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="projects-approve" id="projects-approve"
                                                                {{ in_array('projects-approve', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="projects-approve" style="font-size: 14px;">projects-approve</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="projects-grade" id="projects-grade"
                                                                {{ in_array('projects-grade', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="projects-grade" style="font-size: 14px;">projects-grade</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="project-files-manage" id="project-files-manage"
                                                                {{ in_array('project-files-manage', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="project-files-manage" style="font-size: 14px;">project-files-manage</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="project-files-view-all" id="project-files-view-all"
                                                                {{ in_array('project-files-view-all', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="project-files-view-all" style="font-size: 14px;">project-files-view-all</label>
                                                        </div>
                                                    </div>

                                                    {{-- Academic Management Permissions --}}
                                                    <div class="col-md-6 mb-3">
                                                        <h6 class="text-warning" style="font-size: 15px;">🎓 Academic Management</h6>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="students-manage" id="students-manage"
                                                                {{ in_array('students-manage', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="students-manage" style="font-size: 14px;">Classrooms</label>
                                                        </div>
                                                          <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="students-manage" id="students-manage"
                                                                {{ in_array('students-manage', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="students-manage" style="font-size: 14px;">students-manage</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="subjects-manage" id="subjects-manage"
                                                                {{ in_array('subjects-manage', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="subjects-manage" style="font-size: 14px;">subjects-manage</label>
                                                        </div>
                                                      
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="sections-manage" id="sections-manage"
                                                                {{ in_array('sections-manage', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="sections-manage" style="font-size: 14px;">sections-manage</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="batch-upload-students" id="batch-upload-students"
                                                                {{ in_array('batch-upload-students', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="batch-upload-students" style="font-size: 14px;">batch-upload-students</label>
                                                        </div>
                                                    </div>

                                                    {{-- Content Management Permissions --}}
                                                    <div class="col-md-6 mb-3">
                                                        <h6 class="text-info" style="font-size: 15px;">📝 Content Management</h6>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="announcements-manage" id="announcements-manage"
                                                                {{ in_array('announcements-manage', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="announcements-manage" style="font-size: 14px;">announcements-manage</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="events-manage" id="events-manage"
                                                                {{ in_array('events-manage', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="events-manage" style="font-size: 14px;">events-manage</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="forms-manage" id="forms-manage"
                                                                {{ in_array('forms-manage', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="forms-manage" style="font-size: 14px;">forms-manage</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="content-publish" id="content-publish"
                                                                {{ in_array('content-publish', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="content-publish" style="font-size: 14px;">content-publish</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="reactions-moderate" id="reactions-moderate"
                                                                {{ in_array('reactions-moderate', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="reactions-moderate" style="font-size: 14px;">reactions-moderate</label>
                                                        </div>
                                                    </div>

                                                    {{-- System & Reports Permissions --}}
                                                    <div class="col-md-6 mb-3">
                                                        <h6 class="text-danger" style="font-size: 15px;">⚙️ System & Reports</h6>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="settings-manage" id="settings-manage"
                                                                {{ in_array('settings-manage', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="settings-manage" style="font-size: 14px;">settings-manage</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="reports-access" id="reports-access"
                                                                {{ in_array('reports-access', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="reports-access" style="font-size: 14px;">reports-access</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="analytics-view" id="analytics-view"
                                                                {{ in_array('analytics-view', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="analytics-view" style="font-size: 14px;">analytics-view</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="system-admin" id="system-admin"
                                                                {{ in_array('system-admin', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="system-admin" style="font-size: 14px;">system-admin</label>
                                                        </div>
                                                    </div>

                                                    {{-- Basic Access Permissions --}}
                                                    <div class="col-md-6 mb-3">
                                                        <h6 class="text-secondary" style="font-size: 15px;">🔐 Basic Access</h6>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="dashboard-access" id="dashboard-access"
                                                                {{ in_array('dashboard-access', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="dashboard-access" style="font-size: 14px;">dashboard-access</label>
                                                        </div>
                                                        <div class="form-check mb-1">
                                                            <input class="form-check-input" type="checkbox" name="permissions[]" 
                                                                value="profile-manage" id="profile-manage"
                                                                {{ in_array('profile-manage', old('permissions', $userPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="profile-manage" style="font-size: 14px;">profile-manage</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Quick Actions --}}
                                                <div class="mt-3 p-2 bg-light rounded">
                                                    <small class="text-muted" style="font-size: 13px;">Quick Actions:</small><br>
                                                    <button type="button" class="btn btn-sm btn-primary me-2" onclick="selectAllPermissions()">
                                                        Select All
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-secondary me-2" onclick="clearAllPermissions()">
                                                        Clear All
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-info" onclick="resetToRoleDefaults()">
                                                        Reset to Role Defaults
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Form Actions --}}
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="text-muted">
                                                    <small>
                                                        <i class="fas fa-info-circle"></i>
                                                        User created: {{ $user->created_at->format('M d, Y H:i') }}
                                                        @if($user->updated_at != $user->created_at)
                                                            | Last updated: {{ $user->updated_at->format('M d, Y H:i') }}
                                                        @endif
                                                    </small>
                                                </div>
                                              <div class=" dflex mt-3 p-2 bg-light rounded">
                                                    <button type="button" class="btn btn-secondary " data-dismiss="modal">
                                                        Cancel
                                                    </button>

                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fas fa-save"></i> Update User
                                                    </button>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </form>
                    <!-- END: Original Form -->
                </div>
            </div>
        </div>
    </div>
    @endif 
    {{-- End of Edit User Form --}}

  

    {{--6 Batch Upload Section --}}
        <!-- Batch Upload Section -->
        <div class="row column1">
            <div class="col-md-12">
                <div class="white_shd full margin_bottom_30" style="background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="full graph_head" style="padding: 20px 20px 0 20px;">
                        <div class="heading1 margin_0">
                            <h2><i class="fas fa-upload text-primary"></i> Batch Upload Users</h2>
                            <small class="text-muted">Upload an Excel file to create multiple users at once</small>
                        </div>
                    </div>
                    <div class="full price_table padding_infor_info" style="padding: 20px;">
                        
                        <!-- Role Selection -->
                        <div class="row mb-4">
                            <div class="col-lg-12">
                                <div class="alert alert-primary">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <h6 class="mb-2"><i class="fas fa-users-cog"></i> Batch Role Assignment</h6>
                                            <p class="mb-0 small">Select the role to assign to all users in the upload</p>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="batchRole" class="form-label">Assign Role:</label>
                                            <select class="form-select" id="batchRole" onchange="updateTemplate()">
                                                <option value="student">👨‍🎓 Student</option>
                                                <option value="teacher">👩‍🏫 Teacher</option>
                                                <option value="admin">👨‍💼 Admin</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Area -->
                        <div class="row mb-4">
                            <div class="col-lg-8">
                                <div class="upload-area" id="uploadArea">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                    <h5>Drag & Drop Excel File Here</h5>
                                    <p class="text-muted">or click to browse files</p>
                                    <input type="file" id="fileInput" accept=".xlsx,.xls,.csv" style="display: none;">
                                    <div class="mt-3">
                                        <span class="badge bg-info">Supported: .xlsx, .xls, .csv</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="sample-template">
                                    <h6><i class="fas fa-download text-success"></i> Sample Template</h6>
                                    <p class="small text-muted mb-3">Download the template to see the required format</p>
                                    <button class="btn btn-success btn-sm w-100 mb-3" onclick="downloadTemplate()">
                                        <i class="fas fa-download"></i> Download Template
                                    </button>
                                    <div class="alert alert-info small">
                                        <strong>📋 Required columns:</strong><br>
                                        • <strong>id</strong> (will be used as password)<br>
                                        • <strong>name</strong> (full name)<br>
                                        • <strong>email</strong> (unique email address)<br><br>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle"></i> Role will be auto-assigned based on your selection above
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- File Info -->
                        <div id="fileInfo" class="alert alert-info" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-file-excel text-success"></i>
                                    <strong id="fileName"></strong>
                                    <span class="badge bg-secondary ms-2" id="fileSize"></span>
                                </div>
                                <button class="btn btn-sm btn-outline-danger" onclick="clearFile()">
                                    <i class="fas fa-times"></i> Remove
                                </button>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div id="progressContainer" style="display: none;">
                            <div class="progress mb-3">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                     role="progressbar" id="progressBar" style="width: 0%">
                                    <span id="progressText">0%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Data Preview -->
                        <div id="previewContainer" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5><i class="fas fa-eye text-info"></i> Data Preview</h5>
                                <div>
                                    <span class="badge bg-info me-2" id="totalRows">0 users</span>
                                    <button class="btn btn-primary" onclick="processUsers()" id="processBtn">
                                        <i class="fas fa-users"></i> Create Users
                                    </button>
                                </div>
                            </div>
                            
                            <div class="preview-table">
                                <table class="table table-striped table-hover" id="previewTable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Password</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="previewBody">
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Results -->
                        <div id="resultsContainer" style="display: none;">
                            <div class="alert alert-success">
                                <h6><i class="fas fa-check-circle"></i> Batch Upload Complete!</h6>
                                <div class="row mt-3">
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <div class="h4 text-success" id="successCount">0</div>
                                            <small>Successful</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <div class="h4 text-danger" id="errorCount">0</div>
                                            <small>Errors</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <div class="h4 text-warning" id="duplicateCount">0</div>
                                            <small>Duplicates</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <div class="h4 text-info" id="totalProcessed">0</div>
                                            <small>Total Processed</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    {{-- End of Batch Upload Section --}}





    

     {{--3 System Info --}}
        <div class="row column1">
        <div class="col-md-12">
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>System Information</h2>
                    </div>
                </div>
                <div class="full price_table padding_infor_info">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Current User:</strong> {{ Auth::user()->name }}</p>
                            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Role:</strong> 
                                @if(Auth::user()->roles->count() > 0)
                                    <span class="badge badge-success">{{ ucfirst(Auth::user()->roles->first()->name) }}</span>
                                @else
                                    <span class="badge badge-secondary">No Role</span>
                                @endif
                            </p>
                            <p><strong>Server Time:</strong> {{ now()->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
     {{--End of System Info --}}

   



@endsection



@section('custom-js')
<!-- jQuery (required for Bootstrap 4) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Popper.js (required for Bootstrap 4 modals) -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<!-- Bootstrap 4 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

<!-- Your template's original scripts (if any) -->
<script src="/template-admin/js/perfect-scrollbar.min.js"></script>
<script src="/template-admin/js/bootstrap-select.js"></script>
<script src="/template-admin/js/custom.js"></script>

 
     {{-- script Edit Modal --}}
<script>
   
     function openEditModal(userId) {
        // Modify the URL to include edit_user param
        const url = new URL(window.location.href);
        url.searchParams.set('edit_user', userId);
        window.location.href = url.toString(); // Trigger reload with param
    }

    // When page loads and user is present, show modal
    @if(isset($user))
        $(document).ready(function () {
            $('#editUserModal').modal('show');
        });
    @endif


// Role-based permission defaults from seeder
const rolePermissions = {
    admin: [
        'users-manage', 'users-view-all', 'users-assign-roles', 'students-manage',
        'projects-view-all', 'projects-manage', 'projects-approve', 'projects-grade', 
        'project-files-manage', 'project-files-view-all',
        'subjects-manage', 'sections-manage', 'batch-upload-students',
        'announcements-manage', 'events-manage', 'forms-manage', 'content-publish', 'reactions-moderate',
        'settings-manage', 'reports-access', 'analytics-view', 'system-admin',
        'dashboard-access', 'profile-manage'
    ],
    teacher: [
        'students-manage',
        'projects-view-all', 'projects-manage', 'projects-approve', 'projects-grade',
        'project-files-manage', 'project-files-view-all', 
        'sections-manage', 'forms-manage', 'reactions-moderate',
        'dashboard-access', 'profile-manage'
    ],
    student: [
        'projects-manage',
        'project-files-manage',
        'forms-manage',
        'reactions-moderate',
        'dashboard-access',
        'profile-manage'
    ]
};

function updatePermissionsByRole() {
    const selectedRole = document.getElementById('role').value;
    const description = document.getElementById('roleDescription');
    const permissionsList = document.getElementById('rolePermissionsList');
    
    if (selectedRole && rolePermissions[selectedRole]) {
        const permissions = rolePermissions[selectedRole];
        permissionsList.innerHTML = `
            <small class="text-muted">
                Default permissions (${permissions.length}): <br>
                ${permissions.map(p => `<span class="badge badge-sm bg-light text-dark me-1 mb-1">${p}</span>`).join('')}
            </small>
        `;
        description.style.display = 'block';
    } else {
        description.style.display = 'none';
    }
}

function selectAllPermissions() {
    document.querySelectorAll('input[name="permissions[]"]').forEach(checkbox => {
        checkbox.checked = true;
    });
}

function clearAllPermissions() {
    document.querySelectorAll('input[name="permissions[]"]').forEach(checkbox => {
        checkbox.checked = false;
    });
}

function resetToRoleDefaults() {
    const selectedRole = document.getElementById('role').value;
    
    // First clear all
    clearAllPermissions();
    
    // Then set defaults for selected role
    if (selectedRole && rolePermissions[selectedRole]) {
        rolePermissions[selectedRole].forEach(permission => {
            const checkbox = document.getElementById(permission);
            if (checkbox) {
                checkbox.checked = true;
            }
        });
    }
}
// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updatePermissionsByRole();
});

</script>

 {{--end of script Edit Modal --}}




  {{--Script for Batch Download --}}

     <script>


        let uploadedData = [];
        let processedUsers = [];

        // File upload handling
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');

        uploadArea.addEventListener('click', () => fileInput.click());
        uploadArea.addEventListener('dragover', handleDragOver);
        uploadArea.addEventListener('dragleave', handleDragLeave);
        uploadArea.addEventListener('drop', handleDrop);
        fileInput.addEventListener('change', handleFileSelect);

        function handleDragOver(e) {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        }

        function handleDragLeave(e) {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
        }

        function handleDrop(e) {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                processFile(files[0]);
            }
        }

        function handleFileSelect(e) {
            const file = e.target.files[0];
            if (file) {
                processFile(file);
            }
        }

        function processFile(file) {
            // Validate file type
            const allowedTypes = [
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/vnd.ms-excel',
                'text/csv'
            ];
            
            if (!allowedTypes.includes(file.type) && !file.name.match(/\.(xlsx|xls|csv)$/i)) {
                alert('Please select a valid Excel or CSV file (.xlsx, .xls, .csv)');
                return;
            }

            // Show file info
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('fileSize').textContent = formatFileSize(file.size);
            document.getElementById('fileInfo').style.display = 'block';

            // Show progress
            showProgress(0, 'Reading file...');

            // Read file
            const reader = new FileReader();
            reader.onload = function(e) {
                try {
                    const data = new Uint8Array(e.target.result);
                    const workbook = XLSX.read(data, { type: 'array' });
                    const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
                    const jsonData = XLSX.utils.sheet_to_json(firstSheet);
                    
                    if (jsonData.length === 0) {
                        throw new Error('No data found in the file');
                    }

                    uploadedData = jsonData;
                    showProgress(100, 'File processed successfully!');
                    setTimeout(() => {
                        hideProgress();
                        displayPreview();
                    }, 1000);

                } catch (error) {
                    hideProgress();
                    alert('Error reading file: ' + error.message);
                }
            };
            reader.readAsArrayBuffer(file);
        }

        function displayPreview() {
            const tbody = document.getElementById('previewBody');
            tbody.innerHTML = '';
            const selectedRole = document.getElementById('batchRole').value;

            uploadedData.forEach((row, index) => {
                const tr = document.createElement('tr');
                const status = validateRow(row);
                
                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td><strong class="text-primary">${row.id || 'N/A'}</strong></td>
                    <td>${row.name || ''}</td>
                    <td>${row.email || ''}</td>
                    <td><span class="badge ${getRoleBadgeClass(selectedRole)}">${selectedRole.charAt(0).toUpperCase() + selectedRole.slice(1)}</span></td>
                    <td><span class="badge bg-info">${row.id ? row.id : 'N/A'}</span></td>
                    <td><span class="badge ${status.valid ? 'bg-success' : 'bg-danger'}">${status.message}</span></td>
                `;
                tbody.appendChild(tr);
            });

            document.getElementById('totalRows').textContent = `${uploadedData.length} ${selectedRole}s`;
            document.getElementById('previewContainer').style.display = 'block';
        }

        function validateRow(row) {
            if (!row.id || !row.name || !row.email) {
                return { valid: false, message: 'Missing required fields (id, name, email)' };
            }
            if (!isValidEmail(row.email)) {
                return { valid: false, message: 'Invalid email format' };
            }
            if (typeof row.id !== 'string' && typeof row.id !== 'number') {
                return { valid: false, message: 'Invalid ID format' };
            }
            return { valid: true, message: 'Valid' };
        }

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function getRoleBadgeClass(role) {
            if (!role) return 'bg-secondary';
            switch(role.toLowerCase()) {
                case 'admin': return 'bg-danger';
                case 'teacher': return 'bg-warning';
                case 'student': return 'bg-info';
                default: return 'bg-secondary';
            }
        }

        function processUsers() {
            showProgress(0, 'Processing users...');
            let processed = 0;
            let successful = 0;
            let errors = 0;
            let duplicates = 0;

            // Simulate processing (in real implementation, this would be server-side)
            const total = uploadedData.length;
            const interval = setInterval(() => {
                if (processed < total) {
                    const row = uploadedData[processed];
                    const validation = validateRow(row);
                    
                    if (validation.valid) {
                        // Simulate random success/error for demo
                        const random = Math.random();
                        if (random < 0.8) {
                            successful++;
                        } else if (random < 0.9) {
                            duplicates++;
                        } else {
                            errors++;
                        }
                    } else {
                        errors++;
                    }
                    
                    processed++;
                    const progress = (processed / total) * 100;
                    showProgress(progress, `Processing user ${processed} of ${total}...`);
                } else {
                    clearInterval(interval);
                    showProgress(100, 'All users processed!');
                    setTimeout(() => {
                        hideProgress();
                        showResults(successful, errors, duplicates, total);
                    }, 1000);
                }
            }, 100);
        }

        function showResults(successful, errors, duplicates, total) {
            document.getElementById('successCount').textContent = successful;
            document.getElementById('errorCount').textContent = errors;
            document.getElementById('duplicateCount').textContent = duplicates;
            document.getElementById('totalProcessed').textContent = total;
            document.getElementById('resultsContainer').style.display = 'block';
            document.getElementById('previewContainer').style.display = 'none';
        }

        function showProgress(percent, message) {
            document.getElementById('progressContainer').style.display = 'block';
            document.getElementById('progressBar').style.width = percent + '%';
            document.getElementById('progressText').textContent = message;
        }

        function hideProgress() {
            document.getElementById('progressContainer').style.display = 'none';
        }

        function clearFile() {
            fileInput.value = '';
            uploadedData = [];
            document.getElementById('fileInfo').style.display = 'none';
            document.getElementById('previewContainer').style.display = 'none';
            document.getElementById('resultsContainer').style.display = 'none';
            hideProgress();
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function downloadTemplate() {
            const selectedRole = document.getElementById('batchRole').value;
            
            // Create sample data based on selected role
            let templateData = [];
            
            if (selectedRole === 'student') {
                templateData = [
                    { id: '2024001', name: 'John Doe', email: 'john.doe@student.edu' },
                    { id: '2024002', name: 'Jane Smith', email: 'jane.smith@student.edu' },
                    { id: '2024003', name: 'Mike Johnson', email: 'mike.johnson@student.edu' }
                ];
            } else if (selectedRole === 'teacher') {
                templateData = [
                    { id: 'TCH001', name: 'Dr. Sarah Wilson', email: 'sarah.wilson@school.edu' },
                    { id: 'TCH002', name: 'Prof. David Brown', email: 'david.brown@school.edu' },
                    { id: 'TCH003', name: 'Ms. Emily Davis', email: 'emily.davis@school.edu' }
                ];
            } else {
                templateData = [
                    { id: 'ADM001', name: 'Admin User', email: 'admin@school.edu' },
                    { id: 'ADM002', name: 'System Admin', email: 'system.admin@school.edu' }
                ];
            }

            // Create workbook
            const ws = XLSX.utils.json_to_sheet(templateData);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, `${selectedRole.charAt(0).toUpperCase() + selectedRole.slice(1)}s`);

            // Download with role-specific filename
            XLSX.writeFile(wb, `${selectedRole}s_template.xlsx`);
        }

        function updateTemplate() {
            const selectedRole = document.getElementById('batchRole').value;
            // Update the preview if data is already loaded
            if (uploadedData.length > 0) {
                displayPreview();
            }
        }


    </script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
{{--Script for Batch Download --}}


@endsection