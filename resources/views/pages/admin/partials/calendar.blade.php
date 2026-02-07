<!-- Bootstrap 4 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Enhanced announcement color classes */
    .announcement-1 { background-color: #274c43; color: white; }
    .announcement-2 { background-color: #007bff; color: white; }
    .announcement-3 { background-color: #6f42c1; color: white; }
    .announcement-4 { background-color: #dc3545; color: white; }
    .announcement-5 { background-color: #ffc107; color: black; }
    .announcement-6 { background-color: #6c757d; color: white; }

    .announcement {
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 11px;
        margin-bottom: 1px;
        cursor: pointer;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .announcement:hover {
        opacity: 0.8;
    }

    /* Multi-day announcement styling */
    .announcement-multiday {
        border-left: 3px solid;
    }

    .announcement-start { border-radius: 3px 0 0 3px; }
    .announcement-end { border-radius: 0 3px 3px 0; }
    .announcement-middle { border-radius: 0; }
    .announcement-single { border-radius: 3px; }

    /* Calendar specific styles */
    .calendar-container {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 20px;
    }

    .calendar-tools {
        margin-bottom: 20px;
    }

    .calendar-heading {
        font-size: 1.8rem;
        font-weight: bold;
        color: #6b6969;
    }

    .month {
        width: 100%;
        border-collapse: collapse;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .month th, .month td {
        padding: 8px;
        text-align: left;
        vertical-align: top;
        border: 1px solid #dee2e6;
        height: 120px;
        width: 14.28%;
    }

    .month th {
        background-color: #274C43;
        color: white;
        height: auto;
        text-align: center;
        font-weight: bold;
    }

    .today {
        background-color: #e3f2fd;
    }

    .disabled {
        color: #6c757d;
        background-color: #f8f9fa;
    }

    .day-field-wrapper {
        position: relative;
    }

    .day-field {
        font-weight: bold;
        margin-bottom: 5px;
    }

    .announcements-wrapper {
        max-height: 80px;
        overflow-y: auto;
    }

    .btn-custom {
        border-radius: 20px;
        font-weight: 500;
        background-color:#274C43;
    }

    .header-title {
        color: #666666;
        font-weight: 700;
        margin-bottom: 30px;
    }

    /* Event styling matching announcements */
    .event-1 { background-color: #274c43; color: white; }
    .event-2 { background-color: #007bff; color: white; }
    .event-3 { background-color: #6f42c1; color: white; }
    .event-4 { background-color: #dc3545; color: white; }
    .event-5 { background-color: #ffc107; color: black; }
    .event-6 { background-color: #6c757d; color: white; }

    .event {
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 11px;
        margin-bottom: 1px;
        cursor: pointer;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .event:hover {
        opacity: 0.8;
    }


</style>

<div class="calendar-container">
    <div class="calendar-tools">
        <div class="d-flex flex-column flex-lg-row justify-content-center align-items-center">
            <div class="my-2 mr-2 my-lg-0 d-flex justify-content-center">
                <a href="{{ route('admin.admin', ['month' => $currentMonth == 1 ? 12 : $currentMonth - 1, 'year' => $currentMonth == 1 ? $currentYear - 1 : $currentYear]) }}" class="btn btn-secondary btn-sm btn-custom mx-1">
                    <i class="fas fa-chevron-left"></i>
                </a>
                <a href="{{ route('admin.admin', ['month' => $currentMonth == 12 ? 1 : $currentMonth + 1, 'year' => $currentMonth == 12 ? $currentYear + 1 : $currentYear]) }}" class="btn btn-secondary btn-sm btn-custom mx-1">
                    <i class="fas fa-chevron-right"></i>
                </a>
                <a href="{{ route('admin.admin') }}" class="btn btn-success btn-sm btn-custom mx-1">
                    <i class="fas fa-home mr-1"></i>Today
                </a>
            </div>
            <span class="calendar-heading">{{ \Carbon\Carbon::create($currentYear, $currentMonth, 1)->format('F Y') }}</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="month">
            <thead>
                <tr>
                    <th>Sunday</th>
                    <th>Monday</th>
                    <th>Tuesday</th>
                    <th>Wednesday</th>
                    <th>Thursday</th>
                    <th>Friday</th>
                    <th>Saturday</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $firstDayOfMonth = \Carbon\Carbon::create($currentYear, $currentMonth, 1);
                    $lastDayOfMonth = $firstDayOfMonth->copy()->endOfMonth();
                    $startDate = $firstDayOfMonth->copy()->startOfWeek();
                    $endDate = $lastDayOfMonth->copy()->endOfWeek();
                    $currentDate = $startDate->copy();
                @endphp

                @while($currentDate <= $endDate)
                    @if($currentDate->dayOfWeek == 0) <tr> @endif

                    @php
                        $isCurrentMonth = $currentDate->month == $currentMonth;
                        $isToday = $currentDate->isToday();
                        $dayEvents = $events->filter(function($event) use ($currentDate) {
                            return $currentDate->between($event->start_date, $event->end_date);
                        });
                        $dayAnnouncements = $announcements->filter(function($announcement) use ($currentDate) {
                            return $currentDate->between($announcement->start_date, $announcement->end_date);
                        });
                    @endphp

                    <td class="{{ $isToday ? 'today' : '' }} {{ !$isCurrentMonth ? 'disabled' : '' }}">
                        <div class="day-field-wrapper">
                            <div class="day-field">{{ $currentDate->day }}</div>
                            <div class="announcements-wrapper">
                                @foreach($dayEvents as $event)
                                    @php
                                        $validEventClicks = $event->clicks->filter(function ($click) {
                                            return $click->user !== null;
                                        });
                                    @endphp
                                    <div class="event event-{{ $event->color ?? 2 }}" title="{{ $event->title }} - {{ $event->description }}{{ $validEventClicks->count() > 0 ? ' | Viewed by: ' . $validEventClicks->pluck('user.name')->join(', ') : '' }}" onclick="showEventDetails({{ $event->id }}, '{{ addslashes($event->title) }}', '{{ addslashes($event->description ?? '') }}', '{{ $event->start_date }}', '{{ $event->end_date }}', '{{ $event->start_time }}', '{{ $event->end_time }}', {{ $event->color ?? 1 }})">
                                        {{ Str::limit($event->title, 15) }}
                                        @if($validEventClicks->count() > 0)
                                            <div class="viewed-students" style="font-size: 8px; margin-top: 2px; padding: 2px 4px; background-color: rgba(0,0,0,0.05); border-radius: 3px;">
                                                👁 Viewed by: {{ $validEventClicks->pluck('user.name')->join(', ') }}
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                                @foreach($dayAnnouncements as $announcement)
                                    @php
                                        $validClicks = $announcement->clicks->filter(function ($click) {
                                            return $click->user !== null;
                                        });
                                        $clickTooltip = $validClicks->count() > 0 ? ' | Viewed by: ' . $validClicks->pluck('user.name')->join(', ') : '';
                                    @endphp
                                    <div class="announcement announcement-{{ $announcement->color ?? 1 }}" title="{{ $announcement->title }} - {{ $announcement->description }}{{ $clickTooltip }}" onclick="showAnnouncementDetails({{ $announcement->id }}, '{{ addslashes($announcement->title) }}', '{{ addslashes($announcement->description ?? '') }}', '{{ $announcement->start_date }}', '{{ $announcement->end_date }}', '{{ $announcement->start_time }}', '{{ $announcement->end_time }}', {{ $announcement->color ?? 1 }})">
                                        {{ Str::limit($announcement->title, 15) }}
                                        @if($validClicks->count() > 0)
                                            <div class="viewed-students" style="font-size: 8px; margin-top: 2px; padding: 2px 4px; background-color: rgba(0,0,0,0.05); border-radius: 3px;">
                                                👁 Viewed by: {{ $validClicks->pluck('user.name')->join(', ') }}
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </td>

                    @php $currentDate->addDay(); @endphp
                    @if($currentDate->dayOfWeek == 0) </tr> @endif
                @endwhile
            </tbody>
        </table>
    </div>
</div>


