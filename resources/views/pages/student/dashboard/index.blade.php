@extends('pages.admin.layout')

@section('customm-css')


@endsection


@section('content')
{{--1 Page Title --}}
<div class="row column_title">
    <div class="col-md-12">
        <div class="page_title">
            <h2>Student Dashboard</h2>
        </div>
 
        
</div>

         {{-- Entry Title --}}
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <div class="heading1 margin_0">
                            <h2><i class="fa fa-user-tie"></i> Welcome back, {{ $student->name }}!</h2>
                        </div>
                    </div>
                    <div class="full progress_bar_inner">
                        <div class="padding_infor_info">
                            <div class="d-flex align-items-center">
                                <div class="teacher-avatar mr-4">
                                    <i class="fa fa-user-circle fa-4x text-primary"></i>
                                </div>
                                <div>
                                    <h4 class="mb-1">{{ $student->name }}</h4>
                                    <p class="text-muted mb-0">{{ $student->email }}</p>
                                    <p class="text-muted mb-0">
                                        <i class="fa fa-calendar"></i> Member since {{ $student->created_at->format('F Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        
                  

    {{-- Join Classroom for Student --}}
                        <div class="col-md-6">
                           <div class="row">
                           <div class="white_shd full margin_bottom_30">
                              <div class="full graph_head">
                                 <div class="heading1 margin_0">
                                    <h2>Join Class</h2>
                                 </div>
                              </div>
                              
                              <div class="full inner_elements">
                                 <div class="row">
                                    <div class="col-md-12">
                                       <div class="card shadow-sm mb-4">
                           <div class="card-body">
                              

                                                      @if($classrooms && $classrooms->count() > 0)
                            @foreach($classrooms as $classroom)
                                <div class="card shadow-sm mb-4">
                                    <div class="card-body">
                                        <h5>{{ $classroom->subject->name }}</h5>
                                        <p><strong>Code:</strong> {{ $classroom->subject->code }}</p>
                                        <p><strong>Section:</strong> {{ $classroom->section->name }}</p>
                                        <p><strong>Teacher:</strong> {{ $classroom->teacher->name }}</p>
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <a href="{{ route('student.classroom', $classroom->id) }}" class="btn btn-primary">
                                                Go to Classroom
                                            </a>
                                            
                                            <!-- Optional: Add join button if needed -->
                                            <small class="text-muted">
                                                Created: {{ $classroom->created_at->format('M d, Y') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="card shadow-sm mb-4">
                                <div class="card-body text-center">
                                    <h5 class="text-muted">No Classrooms Available</h5>
                                    <p class="text-muted">There are currently no classrooms available to join.</p>
                                </div>
                            </div>
                        @endif
                    </div>

                        </div>

                     </div>
                  </div>
               </div>
            </div>
         </div>
</div>

{{-- Display Classrooms --}}
@if($classrooms->count() > 0)
<div class="row">
    <div class="col-md-12">
        <div class="white_shd full margin_bottom_30">
            <div class="full graph_head">
                <div class="heading1 margin_0">
                    <h2>My Classrooms</h2>
                </div>
            </div>
            <div class="full inner_elements">
                <div class="row">
                    @foreach($classrooms as $classroom)
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">{{ $classroom->subject->name ?? 'N/A' }}</h5>
                                <p class="card-text">
                                    Teacher: {{ $classroom->teacher->name ?? 'N/A' }}<br>
                                    Section: {{ $classroom->section->name ?? 'N/A' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@else
<div class="row">
    <div class="col-md-12">
        <div class="alert alert-info">
            No classrooms assigned yet.
        </div>
    </div>
</div>
@endif

                        


{{-- Announcement and Events Details --}}

                                                                                 <div class="col-lg-6">
                                             <div class="white_shd full margin_bottom_30">
                                                <div class="full graph_head">
                                                      <div class="heading1 margin_0">
                                                         <h2><i class="fa fa-question-circle"></i> Announcements & Events</h2>
                                                      </div>
                                                </div>

                                                <div class="msg_list_main">
                                                      
                                                      {{-- Announcements Section --}}
                                                      <div class="p-2 mb-3 rounded"> {{-- light blue --}}
                                                         <h5 class="mb-2"><i class="fa fa-comments-o"></i> Announcements</h5>
                                                         @forelse ($announcements as $announcement)                    
                                                            <ul class="msg_list">
                                                                  <li>
                                                                     <span>
                                                                        <span class="name_user">{{ $announcement->title }}</span>
                                                                        <span class="msg_user text-primary">{{ $announcement->description ?? 'No description.' }}</span>
                                                                        <span class="time_ago">{{ $announcement->created_at->diffForHumans() }}</span>
                                                                     </span>
                                                                  </li>
                                                            </ul>
                                                         @empty
                                                            <p class="text-muted">No announcements available.</p>
                                                         @endforelse
                                                      </div>

                                                      {{-- Events Section --}}
                                                      <div class="p-2 rounded"> {{-- light green --}}
                                                         <h5 class="mb-2"><i class="fa fa-calendar"></i> Events</h5>
                                                         @forelse ($events as $event)                    
                                                            <ul class="msg_list">
                                                                  <li>
                                                                     <span>
                                                                        <span class="name_user">{{ $event->title }}</span>
                                                                        <span class="msg_user text-success">{{ $event->description ?? 'No description.' }}</span>
                                                                        <span class="time_ago">{{ $event->created_at->diffForHumans() }}</span>
                                                                     </span>
                                                                  </li>
                                                            </ul>
                                                         @empty
                                                            <p class="text-muted">No events available.</p>
                                                         @endforelse
                                                      </div>

                                                </div>
                                             </div>
                                             </div>



   


  
</div>

{{-- end of Title --}}



@endsection
@section('custom-js')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Popper.js (required for Bootstrap 4 modals and dropdowns) -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

<!-- Bootstrap 4 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

<!-- Your template's original scripts (if any) -->
<script src="/template-admin/js/perfect-scrollbar.min.js"></script>
<script src="/template-admin/js/bootstrap-select.js"></script>
<script src="/template-admin/js/custom.js"></script>





@endsection