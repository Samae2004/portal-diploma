@extends('pages.student.layout')

@section('custom-css')
<style>
.student-avatar {
    flex-shrink: 0;
}

.white_shd {
    background: #fff;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border-radius: 0.375rem;
}

.full.graph_head {
    background: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    padding: 1rem 1.5rem;
}

.full.progress_bar_inner {
    padding: 0;
}

.padding_infor_info {
    padding: 1.5rem;
}

.margin_bottom_30 {
    margin-bottom: 2rem;
}

.heading1.margin_0 h2 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
    color: #495057;
}

.clickable-item {
    transition: background-color 0.2s ease;
}

.clickable-item:hover {
    background-color: #f0f8ff !important;
}

.clickable-item.clicked {
    background-color: #e3f2fd !important;
}

.modal { display: none; position: fixed; z-index: 1000; padding-top: 60px; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.7); }
.modal-content { margin: auto; padding: 20px; max-width: 800px; background: #fff; border-radius: 8px; }
.modal-content img, .modal-content iframe { width: 100%; height: 400px; }
.close { position: absolute; top: 20px; right: 35px; color: #fff; font-size: 40px; font-weight: bold; cursor: pointer; }
.close:hover { color: #bbb; }
</style>

@endsection


@section('content')
{{--1 Page Title --}}
<div class="row column_title">
    <div class="col-md-12">
        <div class="page_title">
            <h2>Student Dashboard</h2>
        </div>
    </div>
</div>

<!-- Welcome Section -->
<div class="row">
    <div class="col-md-12">
        <div class="white_shd full margin_bottom_30">
            <div class="full graph_head">
                <div class="heading1 margin_0">
                    <h2><i class="fa fa-user-graduate"></i> Welcome back, {{ $user->name }}!</h2>
                </div>
            </div>
            <div class="full progress_bar_inner">
                <div class="padding_infor_info">
                    <div class="d-flex align-items-center">
                        <div class="student-avatar mr-4">
                            <i class="fa fa-user-circle fa-4x text-primary"></i>
                        </div>
                        <div>
                            <h4 class="mb-1">{{ $user->name }}</h4>
                            <p class="text-muted mb-0">{{ $user->email }}</p>
                            <p class="text-muted mb-0">
                                <i class="fa fa-calendar"></i> Member since {{ $user->created_at->format('F Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
                    <!-- tab style 3 -->



{{-- Display Classrooms --}}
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
            <div class="full progress_bar_inner">
                <div class="padding_infor_info">
                    <div class="row">
                        @foreach($classrooms as $classroom)
                        <div class="col-md-6">
                            <div class="classroom-card mb-3">
                                <div class="card border-left-primary">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-8">
                                                <h5 class="card-title mb-1">
                                                    <i class="fa fa-book text-success"></i>
                                                    {{ $classroom->subject->name ?? 'N/A' }}
                                                </h5>
                                                <p class="text-dark mb-1">
                                                    Teacher: {{ $classroom->teacher->name ?? 'N/A' }}
                                                </p>
                                                <p class="text-dark mb-1">
                                                    Section: {{ $classroom->section->name ?? 'N/A' }}
                                                </p>
                                                <small class="text-muted">
                                                    <i class="fa fa-calendar text-success"></i> Joined {{ $classroom->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                            <div class="col-md-4 text-right">
                                                <a href="{{ route('student.classroom.show', $classroom->id) }}" class="btn btn-success btn-sm">
                                                    <i class="fa fa-eye"></i> View Classroom
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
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

{{-- Forms Section --}}
<div class="row">
    <div class="col-md-12">
        <div class="white_shd full margin_bottom_30">
            <div class="full graph_head">
                <div class="heading1 margin_0">
                    <h2><i class="fa fa-file-text"></i> Forms & Documents</h2>
                </div>
            </div>
            <div class="full progress_bar_inner">
                <div class="padding_infor_info">
                    @if($forms->count() > 0)
                        <div class="row">
                            @foreach($forms as $form)
                            <div class="col-md-6 mb-3">
                                <div class="card border-left-info">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-8">
                                                <h6 class="card-title mb-1">
                                                    <i class="fa fa-file text-info"></i>
                                                    {{ $form->original_filename }}
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="fa fa-calendar"></i> Uploaded {{ $form->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                            <div class="col-md-4 text-right">
                                                <button class="btn btn-info btn-sm view-file"
                                                    data-id="{{ $form->id }}"
                                                    data-type="{{ pathinfo($form->filename, PATHINFO_EXTENSION) }}"
                                                    data-url="{{ asset('storage/'.$form->filename) }}">
                                                    <i class="fa fa-eye"></i> View
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fa fa-file-o fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Forms Available</h5>
                            <p class="text-muted">Forms and documents will appear here when uploaded by administrators.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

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
                    <li class="clickable-item" data-type="announcement" data-id="{{ $announcement->id }}" style="cursor: pointer;">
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
                    <li class="clickable-item" data-type="event" data-id="{{ $event->id }}" style="cursor: pointer;">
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

<!-- Preview Modal -->
<div id="previewModal" class="modal">
    <span class="close">&times;</span>
    <div class="modal-content" id="modalContent"></div>
</div>

{{-- AL's Classrooms Invitations --}}
@if($notifications->count() > 0)
<div class="row">
    <div class="col-md-12">
        <div class="white_shd full margin_bottom_30">
            <div class="full graph_head">
                <div class="heading1 margin_0">
                    <h2>Classroom Invitations</h2>
                </div>
            </div>
            <div class="full inner_elements">
                @php
                $unread = $notifications->whereNull('read_at')->sortByDesc('created_at');
                $read = $notifications->whereNotNull('read_at')->sortByDesc('created_at');
                $notifications = $unread->merge($read)->values();
                @endphp
                <ul class="list-group">
                    @foreach($notifications as $notification)
<li class="list-group-item d-flex justify-content-between align-items-center">
    <div>
        <a href="{{ route('student.classroom.show', $notification->data['classroom_id']) }}" class="text-decoration-none text-dark {{ !$notification->read_at ? 'font-weight-bold' : '' }}">
            {{ $notification->data['message'] }}
        </a>
        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
    </div>
    @if($notification->read_at)
        <span class="badge bg-success text-light">Joined</span>
    @else
        <button class="btn btn-primary btn-sm join-btn" data-classroom-id="{{ $notification->data['classroom_id'] }}">
            <i class="fa fa-plus"></i> Join
        </button>
    @endif
</li>
@endforeach

                </ul>
            </div>
        </div>
    </div>
</div>
@endif




@endsection

@section('custom-css')
.classroom-card {
    transition: transform 0.2s ease-in-out;
}

.classroom-card:hover {
    transform: translateY(-2px);
}

.card.border-left-primary {
    border-left: 4px solid #007bff !important;
}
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

<!-- Push Notification Script -->
<script>
$(document).ready(function() {
    // Register service worker
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js')
            .then(function(registration) {
                console.log('Service Worker registered successfully:', registration);
            })
            .catch(function(error) {
                console.log('Service Worker registration failed:', error);
            });
    }

    // Request notification permission and subscribe
    if ('Notification' in window && 'serviceWorker' in navigator) {
        Notification.requestPermission().then(function(permission) {
            if (permission === 'granted') {
                subscribeUserToPush();
            }
        });
    }

    function subscribeUserToPush() {
        navigator.serviceWorker.ready.then(function(registration) {
            registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array('{{ config("webpush.vapid.public_key") }}')
            }).then(function(subscription) {
                fetch('/push/subscribe', {
                    method: 'POST',
                    body: JSON.stringify(subscription),
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
            }).catch(function(error) {
                console.log('Failed to subscribe the user: ', error);
            });
        });
    }

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding)
            .replace(/-/g, '+')
            .replace(/_/g, '/');

        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);

        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }
});
</script>

<script>
$(document).ready(function() {
    // Handle join button click
    $('.join-btn').on('click', function() {
        var button = $(this);
        var classroomId = button.data('classroom-id');
        var listItem = button.closest('.list-group-item');

        // Disable button and show loading state
        button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Joining...');

        // Send AJAX request to join classroom
        $.ajax({
            url: '/student/classroom/' + classroomId + '/join',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Update the UI to show joined state
                    listItem.find('.font-weight-bold').removeClass('font-weight-bold');
                    button.replaceWith('<span class="badge bg-success text-light">Joined</span><a href="/student/classroom/' + classroomId + '" class="btn btn-success btn-sm ml-2"><i class="fa fa-eye"></i> View</a>');

                    // Refresh the My Classrooms section
                    refreshClassrooms();
                } else {
                    alert('Error: ' + response.message);
                    button.prop('disabled', false).html('<i class="fa fa-plus"></i> Join');
                }
            },
            error: function(xhr) {
                alert('Error joining classroom. Please try again.');
                button.prop('disabled', false).html('<i class="fa fa-plus"></i> Join');
            }
        });
    });

    // Handle click tracking for announcements and events
    $('.clickable-item').on('click', function() {
        var item = $(this);
        var type = item.data('type'); // 'announcement' or 'event'
        var id = item.data('id');

        // Send AJAX request to track the click
        $.ajax({
            url: '{{ route("student.track.click") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                type: type,
                id: id
            },
            success: function(response) {
                if (response.success) {
                    // Optional: Add visual feedback (e.g., change color briefly)
                    item.addClass('clicked');
                    setTimeout(function() {
                        item.removeClass('clicked');
                    }, 200);
                } else {
                    console.log('Click tracking failed:', response.message);
                }
            },
            error: function(xhr) {
                console.log('Error tracking click:', xhr.responseText);
            }
        });
    });

    // Function to refresh the My Classrooms section
    function refreshClassrooms() {
        // You could make an AJAX call to get updated classrooms data
        // For now, we'll just reload the page or you can implement a more sophisticated refresh
        location.reload();
    }
});

// Preview modal
const previewModal = document.getElementById('previewModal');
const previewContent = document.getElementById('modalContent');
const closePreview = document.querySelector('#previewModal .close');

document.querySelectorAll('.view-file').forEach(btn => {
    btn.addEventListener('click', function(){
        const type = btn.dataset.type.toLowerCase();
        const url = btn.dataset.url;
        const id = btn.dataset.id;

        if(['jpg','jpeg','png','gif'].includes(type)){
            previewContent.innerHTML = `<img src="${url}" style="max-width:100%; max-height:80vh;">`;
        } else if(type === 'pdf'){
            previewContent.innerHTML = `<iframe src="${url}" frameborder="0" style="width:100%; height:80vh;"></iframe>`;
        } else if(['pptx','docx','xlsx'].includes(type)){
            previewContent.innerHTML = `<iframe src="/forms/preview/${id}" frameborder="0" style="width:100%; height:80vh;"></iframe>`;
        } else {
            previewContent.innerHTML = `<p>Cannot preview this file type.</p>`;
        }

        previewModal.style.display = 'block';
    });
});

closePreview.onclick = () => { previewModal.style.display = 'none'; }
window.onclick = e => { if(e.target == previewModal) previewModal.style.display = 'none'; }
</script>

@endsection
