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
                    <!-- tab style 3 -->
                        <div class="col-md-6">
                           <div class="white_shd full margin_bottom_30">
                              <div class="full graph_head">
                                 <div class="heading1 margin_0">
                                    <h2>Tab Bar Style 3</h2>
                                 </div>
                              </div>
                              <div class="full inner_elements">
                                 <div class="row">
                                    <div class="col-md-12">
                                       <div class="tab_style3">
                                          <div class="tabbar padding_infor_info">
                                             <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                                <a class="nav-link active" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="true">Home</a>
                                                <a class="nav-link" id="v-pills-profile-tab" data-toggle="pill" href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" aria-selected="false">Profile</a>
                                                <a class="nav-link" id="v-pills-messages-tab" data-toggle="pill" href="#v-pills-messages" role="tab" aria-controls="v-pills-messages" aria-selected="false">Messages</a>
                                                <a class="nav-link" id="v-pills-settings-tab" data-toggle="pill" href="#v-pills-settings" role="tab" aria-controls="v-pills-settings" aria-selected="false">Settings</a>
                                             </div>
                                             <div class="tab-content" id="v-pills-tabContent">
                                                <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                                   <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et 
                                                      quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos 
                                                      qui ratione voluptatem sequi nesciunt.
                                                   </p>
                                                </div>
                                                <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                                                   <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et 
                                                      quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos 
                                                      qui ratione voluptatem sequi nesciunt.
                                                   </p>
                                                </div>
                                                <div class="tab-pane fade" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab">
                                                   <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et 
                                                      quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos 
                                                      qui ratione voluptatem sequi nesciunt.
                                                   </p>
                                                </div>
                                                <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab">
                                                   <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et 
                                                      quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos 
                                                      qui ratione voluptatem sequi nesciunt.
                                                   </p>
                                                </div>
                                             </div>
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