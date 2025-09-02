@extends('pages.admin.layout')
 @section('custom-css')
    <!-- Bootstrap 4 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Enhanced event color classes */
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
        
        /* Multi-day event styling */
        .event-multiday {
            border-left: 3px solid;
        }
        
        .event-start { border-radius: 3px 0 0 3px; }
        .event-end { border-radius: 0 3px 3px 0; }
        .event-middle { border-radius: 0; }
        .event-single { border-radius: 3px; }
        
        /* Bootstrap 4 custom alert positioning */
        .alert-custom {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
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
        
        .add-event-icon {
            position: absolute;
            top: 0;
            right: 0;
            color: #28a745;
            cursor: pointer;
            font-size: 12px;
        }
        
        .events-wrapper {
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
    </style>

@endsection

@section('content')

   
<body>
    {{-- Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
                <h2>Event </h2>
            </div>
        </div>
    </div>
    
    {{-- Calendar Div --}}
    <div class="container-fluid mt-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-11 col-xl-10">
                
                
                <div class="calendar-container">
                    <div class="calendar-tools">
                        <div class="d-flex flex-column flex-lg-row justify-content-center align-items-center">
                            <div class="my-2 mr-2 my-lg-0 d-flex justify-content-center">
                                <button class="btn btn-secondary btn-sm btn-custom mx-1" onclick="goToToday()">
                                    <i class="fas fa-home mr-1 "></i>Today
                                </button>
                                <button class="btn btn-secondary btn-sm btn-custom mx-1" onclick="previousMonth()">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button class="btn btn-secondary btn-sm btn-custom mx-1" onclick="nextMonth()">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                            <span class="calendar-heading  " id="calendarHeading">July 2025</span>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            <div class="mr-3">
                                <select class="form-control form-control-sm" id="viewSelect">
                                    <option value="month">Month View</option>
                                    <option value="week">Week View</option>
                                    <option value="list">List View</option>
                                </select>
                            </div>
                            <button class="btn btn-success btn-m btn-custom mr-2 " onclick="showAddEventModal()">
                                <i class="fas fa-plus mr-1"></i>Add Event
                            </button>
                            <button class="btn btn-info btn-m btn-custom" onclick="refreshCalendar()">
                                <i class="fas fa-sync-alt mr-1"></i>Refresh
                            </button>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="month" id="calendarTable">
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
                            <tbody id="calendarBody">
                                <!-- Calendar days will be generated here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Calendar Div--}}

    <!-- Add Event Modal -->
    <div class="modal fade" id="addEventModal" tabindex="-1" role="dialog" aria-labelledby="addEventModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addEventModalLabel">
                        <i class="fas fa-calendar-plus mr-2"></i>Add New Event
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="eventForm">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="eventTitle" class="form-label">
                                        <i class="fas fa-heading mr-1"></i>Event Title *
                                    </label>
                                    <input type="text" class="form-control" id="eventTitle" required placeholder="Enter event title">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="eventColor" class="form-label">
                                        <i class="fas fa-palette mr-1"></i>Color
                                    </label>
                                    <select class="form-control" id="eventColor">
                                        <option value="1">🟢 Green</option>
                                        <option value="2">🔵 Blue</option>
                                        <option value="3">🟣 Purple</option>
                                        <option value="4">🔴 Red</option>
                                        <option value="5">🟡 Yellow</option>
                                        <option value="6">⚫ Gray</option> 
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="eventDescription" class="form-label">
                                <i class="fas fa-align-left mr-1"></i>Description
                            </label>
                            <textarea class="form-control" id="eventDescription" rows="3" placeholder="Event description (optional)"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="eventStartDate" class="form-label">
                                        <i class="fas fa-calendar-day mr-1"></i>Start Date *
                                    </label>
                                    <input type="date" class="form-control" id="eventStartDate" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="eventEndDate" class="form-label">
                                        <i class="fas fa-calendar-day mr-1"></i>End Date
                                    </label>
                                    <input type="date" class="form-control" id="eventEndDate">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="eventStartTime" class="form-label">
                                        <i class="fas fa-clock mr-1"></i>Start Time
                                    </label>
                                    <input type="time" class="form-control" id="eventStartTime">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="eventEndTime" class="form-label">
                                        <i class="fas fa-clock mr-1"></i>End Time
                                    </label>
                                    <input type="time" class="form-control" id="eventEndTime">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-primary" onclick="addEvent()">
                        <i class="fas fa-save mr-1"></i>Save Event
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Details Modal -->
    <div class="modal fade" id="eventDetailsModal" tabindex="-1" role="dialog" aria-labelledby="eventDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="eventDetailsModalLabel">
                        <i class="fas fa-info-circle mr-2"></i>Event Details
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="eventDetailsBody">
                    <!-- Event details will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-warning" onclick="editEvent()">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </button>
                    <button type="button" class="btn btn-danger" onclick="deleteEvent()">
                        <i class="fas fa-trash mr-1"></i>Delete
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Event Modal -->
    <div class="modal fade" id="editEventModal" tabindex="-1" role="dialog" aria-labelledby="editEventModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="editEventModalLabel">
                        <i class="fas fa-edit mr-2"></i>Edit Event
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editEventForm">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="editEventTitle" class="form-label">
                                        <i class="fas fa-heading mr-1"></i>Event Title *
                                    </label>
                                    <input type="text" class="form-control" id="editEventTitle" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="editEventColor" class="form-label">
                                        <i class="fas fa-palette mr-1"></i>Color
                                    </label>
                                    <select class="form-control" id="editEventColor">
                                        <option value="1">🟢 Green</option>
                                        <option value="2">🔵 Blue</option>
                                        <option value="3">🟣 Purple</option>
                                        <option value="4">🔴 Red</option>
                                        <option value="5">🟡 Yellow</option>
                                        <option value="6">⚫ Gray</option> 
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="editEventDescription" class="form-label">
                                <i class="fas fa-align-left mr-1"></i>Description
                            </label>
                            <textarea class="form-control" id="editEventDescription" rows="3"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="editEventStartDate" class="form-label">
                                        <i class="fas fa-calendar-day mr-1"></i>Start Date *
                                    </label>
                                    <input type="date" class="form-control" id="editEventStartDate" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="editEventEndDate" class="form-label">
                                        <i class="fas fa-calendar-day mr-1"></i>End Date
                                    </label>
                                    <input type="date" class="form-control" id="editEventEndDate">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="editEventStartTime" class="form-label">
                                        <i class="fas fa-clock mr-1"></i>Start Time
                                    </label>
                                    <input type="time" class="form-control" id="editEventStartTime">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="editEventEndTime" class="form-label">
                                        <i class="fas fa-clock mr-1"></i>End Time
                                    </label>
                                    <input type="time" class="form-control" id="editEventEndTime">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-primary" onclick="updateEvent()">
                        <i class="fas fa-save mr-1"></i>Update Event
                    </button>
                </div>
            </div>
        </div>
    </div>
  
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




<script>
    let currentDate = new Date();
    let events = [];
    let eventIdCounter = 1;
    let selectedEventId = null;
    let selectedDate = null;

    // Initialize calendar when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        loadEvents();
        generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
        // Auto-refresh every 30 seconds to sync with database
        setInterval(loadEvents, 30000);
    });

    // Load events from database with enhanced error handling
    async function loadEvents() {
        try {
            const response = await fetch('/admin/events/data', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            
                }
            });
            
            if (response.ok) {
                const result = await response.json();
                if (result.success) {
                    events = Array.isArray(result.data) ? result.data : [];
                    
                    // Ensure proper data structure
                    events = events.map(event => ({
                        id: event.id,
                        title: event.title || event.name,
                        description: event.description || '',
                        start_date: event.start_date,
                        end_date: event.end_date || event.start_date,
                        start_time: event.start_time || null,
                        end_time: event.end_time || null,
                        color: parseInt(event.color) || 1,
                        created_at: event.created_at,
                        updated_at: event.updated_at
                    }));
                    
                    // Update counter to prevent ID conflicts
                    if (events.length > 0) {
                        eventIdCounter = Math.max(...events.map(e => e.id)) + 1;
                    }
                    
                    generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
                    console.log('Loaded events:', events.length);
                } else {
                    console.error('Failed to load events:', result.message);
                    showAlert(result.message || 'Failed to load events', 'warning');
                }
            } else {
                console.error('Failed to load events:', response.status, response.statusText);
                showAlert('Failed to load events from database', 'warning');
            }
        } catch (error) {
            console.error('Error loading events:', error);
            showAlert('Error connecting to database', 'danger');
        }
    }

    // Refresh calendar manually
    function refreshCalendar() {
        showAlert('Refreshing calendar...', 'info');
        loadEvents();
    }

    // Save event to database
    async function saveEvent(eventData) {
        try {
            const response = await fetch('/admin/events/store', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(eventData)
            });

            const result = await response.json();

            if (response.ok && result.success) {
                // Reload all events to ensure sync
                await loadEvents();
                showAlert(result.message || 'Event added successfully!', 'success');
                return result.data;
            } else {
                throw new Error(result.message || 'Failed to save event');
            }
        } catch (error) {
            console.error('Error saving event:', error);
            showAlert('Error saving event: ' + error.message, 'danger');
            throw error;
        }
    }

    

    // Update event in database
    async function updateEventInDB(id, eventData) {
        try {
            const response = await fetch(`/admin/events/update/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(eventData)
            });

            const result = await response.json();

            if (response.ok && result.success) {
                // Reload all events to ensure sync
                await loadEvents();
                showAlert(result.message || 'Event updated successfully!', 'success');
                return result.data;
            } else {
                throw new Error(result.message || 'Failed to update event');
            }
        } catch (error) {
            console.error('Error updating event:', error);
            showAlert('Error updating event: ' + error.message, 'danger');
            throw error;
        }
    }

    // Delete event from database
    async function deleteEventFromDB(id) {
        try {
            const response = await fetch(`/admin/events/delete/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const result = await response.json();

            if (response.ok && result.success) {
                // Reload all events to ensure sync
                await loadEvents();
                showAlert(result.message || 'Event deleted successfully!', 'success');
            } else {
                throw new Error(result.message || 'Failed to delete event');
            }
        } catch (error) {
            console.error('Error deleting event:', error);
            showAlert('Error deleting event: ' + error.message, 'danger');
            throw error;
        }
    }

    // Enhanced calendar generation with better multi-day event handling
    function generateCalendar(year, month) {
        const firstDay = new Date(year, month, 1);
        const lastDayOfMonth = new Date(year, month + 1, 0);
        const firstDayWeekday = firstDay.getDay();
        const daysInMonth = lastDayOfMonth.getDate();
        
        const calendarBody = document.getElementById('calendarBody');
        calendarBody.innerHTML = '';
        
        // Update heading
        document.getElementById('calendarHeading').textContent = 
            firstDay.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
        
        let date = 1;
        let nextMonthDate = 1;
        const today = new Date();
        
        // Generate 6 weeks
        for (let week = 0; week < 6; week++) {
            const row = document.createElement('tr');
            
            // Generate 7 days
            for (let day = 0; day < 7; day++) {
                const cell = document.createElement('td');
                const dayFieldWrapper = document.createElement('div');
                dayFieldWrapper.className = 'day-field-wrapper';
                
                const dayField = document.createElement('div');
                dayField.className = 'day-field';
                
                const addIcon = document.createElement('i');
                addIcon.className = 'fas fa-plus add-event-icon';
                addIcon.style.display = 'none';
                
                const eventsWrapper = document.createElement('div');
                eventsWrapper.className = 'events-wrapper';
                
                let cellDate;
                
                if (week === 0 && day < firstDayWeekday) {
                    // Previous month days
                    const prevMonth = month === 0 ? 11 : month - 1;
                    const prevYear = month === 0 ? year - 1 : year;
                    const daysInPrevMonth = new Date(prevYear, prevMonth + 1, 0).getDate();
                    const prevDate = daysInPrevMonth - firstDayWeekday + day + 1;
                    
                    dayField.textContent = prevDate;
                    cell.className = 'disabled';
                    cellDate = formatDate(prevYear, prevMonth, prevDate);
                } else if (date <= daysInMonth) {
                    // Current month days
                    dayField.textContent = date;
                    cellDate = formatDate(year, month, date);
                    
                    // Check if today
                    if (year === today.getFullYear() && 
                        month === today.getMonth() && 
                        date === today.getDate()) {
                        cell.className = 'today';
                    }
                    
                    // Show add icon on hover for current month days
                    cell.addEventListener('mouseenter', () => {
                        addIcon.style.display = 'block';
                    });
                    cell.addEventListener('mouseleave', () => {
                        addIcon.style.display = 'none';
                    });
                    
                    date++;
                } else {
                    // Next month days
                    dayField.textContent = nextMonthDate;
                    cell.className = 'disabled';
                    const nextMonth = month === 11 ? 0 : month + 1;
                    const nextYear = month === 11 ? year + 1 : year;
                    cellDate = formatDate(nextYear, nextMonth, nextMonthDate);
                    nextMonthDate++;
                }
                
                cell.setAttribute('data-date', cellDate);
                
                // Add click event for adding events
                addIcon.addEventListener('click', (e) => {
                    e.stopPropagation();
                    selectedDate = cellDate;
                    document.getElementById('eventStartDate').value = cellDate;
                    showAddEventModal();
                });
                
                // Add click event for cell
                cell.addEventListener('click', () => {
                    if (!cell.classList.contains('disabled')) {
                        selectedDate = cellDate;
                        document.getElementById('eventStartDate').value = cellDate;
                        showAddEventModal();
                    }
                });
                
                dayFieldWrapper.appendChild(dayField);
                dayFieldWrapper.appendChild(addIcon);
                
                cell.appendChild(dayFieldWrapper);
                cell.appendChild(eventsWrapper);
                
                // Add events for this date with enhanced rendering
                renderEventsForDate(cellDate, eventsWrapper);
                
                row.appendChild(cell);
            }
            
            calendarBody.appendChild(row);
        }
    }

    function formatDate(year, month, day) {
        return `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    }

    // Enhanced event rendering with multi-day support
    function renderEventsForDate(date, container) {
        const dayEvents = getEventsForDate(date);
        
        dayEvents.forEach(event => {
            const eventElement = document.createElement('div');
            const colorClass = `event-${event.color || 1}`;
            
            // Determine if this is a multi-day event and its position
            const startDate = new Date(event.start_date);
            const endDate = new Date(event.end_date);
            const currentDate = new Date(date);
            
            let positionClass = 'event-single';
            if (startDate.getTime() !== endDate.getTime()) {
                if (currentDate.getTime() === startDate.getTime()) {
                    positionClass = 'event-start';
                } else if (currentDate.getTime() === endDate.getTime()) {
                    positionClass = 'event-end';
                } else {
                    positionClass = 'event-middle';
                }
            }
            
            eventElement.className = `event ${colorClass} ${positionClass}`;
            
            // Display title with truncation for long text
            const displayText = event.title || 'Untitled Event';
            eventElement.textContent = displayText;
            eventElement.setAttribute('data-event-id', event.id);
            
            // Enhanced tooltip with more details
            const startTime = event.start_time ? ` at ${event.start_time}` : '';
            const endTime = event.end_time ? ` - ${event.end_time}` : '';
            const timeInfo = startTime || endTime ? `\nTime: ${startTime}${endTime}` : '';
            const dateInfo = startDate.getTime() !== endDate.getTime() ? 
                `\nDuration: ${formatDisplayDate(event.start_date)} - ${formatDisplayDate(event.end_date)}` : '';
            
            eventElement.title = `${displayText}${timeInfo}${dateInfo}\n${event.description || 'No description'}`;
            
            // Add click event with enhanced details
            eventElement.addEventListener('click', (e) => {
                e.stopPropagation();
                showEventDetails(event.id);
            });
            
            container.appendChild(eventElement);
        });
    }

    function getEventsForDate(date) {
        return events.filter(event => {
            const eventStart = new Date(event.start_date);
            const eventEnd = new Date(event.end_date || event.start_date);
            const checkDate = new Date(date);
            
            // Normalize dates to compare only date parts (ignore time)
            eventStart.setHours(0, 0, 0, 0);
            eventEnd.setHours(0, 0, 0, 0);
            checkDate.setHours(0, 0, 0, 0);
            
            return checkDate >= eventStart && checkDate <= eventEnd;
        });
    }

    // Navigation functions
    function previousMonth() {
        currentDate.setMonth(currentDate.getMonth() - 1);
        generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
    }

    function nextMonth() {
        currentDate.setMonth(currentDate.getMonth() + 1);
        generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
    }

    function goToToday() {
        currentDate = new Date();
        generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
    }

    // Modal functions
    function showAddEventModal() {
        $('#addEventModal').modal('show');
        document.getElementById('eventForm').reset();
        if (selectedDate) {
            document.getElementById('eventStartDate').value = selectedDate;
            document.getElementById('eventEndDate').value = selectedDate;
        }
    }

    async function addEvent() {
        const form = document.getElementById('eventForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const title = document.getElementById('eventTitle').value.trim();
        const description = document.getElementById('eventDescription').value.trim();
        const startDate = document.getElementById('eventStartDate').value;
        const endDate = document.getElementById('eventEndDate').value || startDate;
        const startTime = document.getElementById('eventStartTime').value;
        const endTime = document.getElementById('eventEndTime').value;
        const color = document.getElementById('eventColor').value;

        // Validate date range
        if (new Date(endDate) < new Date(startDate)) {
            showAlert('End date cannot be before start date', 'danger');
            return;
        }

        const eventData = {
            title: title,
            description: description,
            start_date: startDate,
            end_date: endDate,
            start_time: startTime || null,
            end_time: endTime || null,
            color: parseInt(color)
        };

        try {
            await saveEvent(eventData);
            
            // Close modal
            $('#addEventModal').modal('hide');
            
        } catch (error) {
            // Error already handled in saveEvent function
        }
    }

    function showEventDetails(eventId) {
        const event = events.find(e => e.id === eventId);
        if (!event) {
            showAlert('Event not found', 'warning');
            return;
        }
        
        selectedEventId = eventId;
        
        const modalBody = document.getElementById('eventDetailsBody');
        
        // Enhanced details display
        const isMultiDay = event.start_date !== event.end_date;
        const hasTime = event.start_time || event.end_time;
        
        let dateTimeInfo = '';
        if (isMultiDay) {
            dateTimeInfo = `${formatDisplayDate(event.start_date)} - ${formatDisplayDate(event.end_date)}`;
        } else {
            dateTimeInfo = formatDisplayDate(event.start_date);
        }
        
        if (hasTime) {
            const timeStr = event.start_time ? 
                (event.end_time ? `${event.start_time} - ${event.end_time}` : event.start_time) :
                event.end_time;
            dateTimeInfo += ` • ${timeStr}`;
        }
        
        const colorNames = {1: 'Green', 2: 'Blue', 3: 'Purple', 4: 'Red', 5: 'Yellow', 6: 'Gray'};
        const colorName = colorNames[event.color] || 'Default';
        
        modalBody.innerHTML = `
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h4 class="card-title mb-0">${event.title}</h4>
                        <span class="badge event-${event.color || 1} px-3 py-2">${colorName}</span>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-calendar-alt mr-2"></i>Schedule
                        </h6>
                        <p class="mb-0">${dateTimeInfo}</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-align-left mr-2"></i>Description
                        </h6>
                        <p class="mb-0">${event.description || '<em class="text-muted">No description provided</em>'}</p>
                    </div>
                    
                    ${event.created_at ? `
                    <div class="row text-muted small">
                        <div class="col-md-6">
                            <i class="fas fa-clock mr-1"></i>
                            Created: ${formatDisplayDateTime(event.created_at)}
                        </div>
                        ${event.updated_at && event.updated_at !== event.created_at ? `
                        <div class="col-md-6">
                            <i class="fas fa-edit mr-1"></i>
                            Updated: ${formatDisplayDateTime(event.updated_at)}
                        </div>
                        ` : ''}
                    </div>
                    ` : ''}
                </div>
            </div>
        `;
        
        $('#eventDetailsModal').modal('show');
    }

    function editEvent() {
        const event = events.find(e => e.id === selectedEventId);
        if (!event) return;
        
        // Populate edit form
        document.getElementById('editEventTitle').value = event.title || '';
        document.getElementById('editEventDescription').value = event.description || '';
        document.getElementById('editEventStartDate').value = event.start_date;
        document.getElementById('editEventEndDate').value = event.end_date || '';
        document.getElementById('editEventStartTime').value = event.start_time || '';
        document.getElementById('editEventEndTime').value = event.end_time || '';
        document.getElementById('editEventColor').value = event.color || 1;
        
        // Store the event ID in the edit form as a data attribute
        document.getElementById('editEventForm').setAttribute('data-event-id', selectedEventId);
        
        // Hide details modal and show edit modal
        $('#eventDetailsModal').modal('hide');
        $('#editEventModal').modal('show');
    }

    async function updateEvent() {
        const form = document.getElementById('editEventForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // Get the event ID from the form data attribute
        const eventId = form.getAttribute('data-event-id');
        if (!eventId) {
            showAlert('Error: Event ID not found', 'danger');
            return;
        }

        const title = document.getElementById('editEventTitle').value.trim();
        const description = document.getElementById('editEventDescription').value.trim();
        const startDate = document.getElementById('editEventStartDate').value;
        const endDate = document.getElementById('editEventEndDate').value || startDate;
        const startTime = document.getElementById('editEventStartTime').value;
        const endTime = document.getElementById('editEventEndTime').value;
        const color = document.getElementById('editEventColor').value;

        // Validate date range
        if (new Date(endDate) < new Date(startDate)) {
            showAlert('End date cannot be before start date', 'danger');
            return;
        }

        const eventData = {
            title: title,
            description: description,
            start_date: startDate,
            end_date: endDate,
            start_time: startTime || null,
            end_time: endTime || null,
            color: parseInt(color)
        };

        try {
            await updateEventInDB(eventId, eventData);
            
            // Close modal
            $('#editEventModal').modal('hide');
            
        } catch (error) {
            // Error already handled in updateEventInDB function
        }
    }

    async function deleteEvent() {
        if (!selectedEventId) return;
        
        const event = events.find(e => e.id === selectedEventId);
        const eventTitle = event ? event.title : 'this event';
        
        if (confirm(`Are you sure you want to delete "${eventTitle}"?\n\nThis action cannot be undone.`)) {
            try {
                await deleteEventFromDB(selectedEventId);
                
                $('#eventDetailsModal').modal('hide');
                
                selectedEventId = null;
                
            } catch (error) {
                // Error already handled in deleteEventFromDB function
            }
        }
    }

    // Enhanced date formatting functions
    function formatDisplayDate(dateString) {
        if (!dateString) return 'Invalid Date';
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', { 
            weekday: 'short',
            year: 'numeric', 
            month: 'short', 
            day: 'numeric' 
        });
    }

    function formatDisplayDateTime(dateTimeString) {
        if (!dateTimeString) return 'Invalid Date';
        const date = new Date(dateTimeString);
        return date.toLocaleDateString('en-US', { 
            year: 'numeric', 
            month: 'short', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    // Enhanced alert system with auto-dismiss (Bootstrap 4 compatible)
    function showAlert(message, type) {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.alert-custom');
        existingAlerts.forEach(alert => alert.remove());
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show alert-custom`;
        
        const icon = type === 'success' ? 'check-circle' : 
                     type === 'danger' ? 'exclamation-triangle' : 
                     type === 'warning' ? 'exclamation-circle' : 'info-circle';
        
        alertDiv.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-${icon} mr-2"></i>
                <span>${message}</span>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        `;
        
        document.body.appendChild(alertDiv);
        
        // Auto dismiss after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                $(alertDiv).alert('close');
            }
        }, 5000);
    }

    // View selector functionality
    document.getElementById('viewSelect').addEventListener('change', function() {
        const selectedView = this.value;
        switch(selectedView) {
            case 'month':
                generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
                break;
            case 'week':
                showAlert('Week view coming soon!', 'info');
                break;
            case 'list':
                showAlert('List view coming soon!', 'info');
                break;
        }
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey || e.metaKey) {
            switch(e.key) {
                case 'n':
                    e.preventDefault();
                    showAddEventModal();
                    break;
                case 'r':
                    e.preventDefault();
                    refreshCalendar();
                    break;
            }
        }
        
        if (e.key === 'Escape') {
            // Close any open modals (Bootstrap 4 way)
            $('.modal.show').modal('hide');
        }
    });

    // Bootstrap 4 modal event handlers - FIXED VERSION
    $(document).ready(function() {
        // Handle modal hidden events
        $('#addEventModal').on('hidden.bs.modal', function () {
            document.getElementById('eventForm').reset();
        });
        
        $('#editEventModal').on('hidden.bs.modal', function () {
            document.getElementById('editEventForm').reset();
            // Remove the data attribute
            document.getElementById('editEventForm').removeAttribute('data-event-id');
        });
        
        // Only reset selectedEventId when details modal is closed AND edit modal is not being shown
        $('#eventDetailsModal').on('hidden.bs.modal', function () {
            // Small delay to check if edit modal is opening
            setTimeout(() => {
                if (!$('#editEventModal').hasClass('show')) {
                    selectedEventId = null;
                }
            }, 100);
        });
    });

    // Export functions for global access
    window.previousMonth = previousMonth;
    window.nextMonth = nextMonth;
    window.goToToday = goToToday;
    window.showAddEventModal = showAddEventModal;
    window.addEvent = addEvent;
    window.editEvent = editEvent;
    window.updateEvent = updateEvent;
    window.deleteEvent = deleteEvent;
    window.refreshCalendar = refreshCalendar;

    // Debug function to check events
    window.debugEvents = function() {
        console.log('Current events:', events);
        console.log('Total events:', events.length);
        events.forEach((event, index) => {
            console.log(`${index + 1}. ${event.title} (${event.start_date} - ${event.end_date}) Color: ${event.color}`);
        });
    };

    // Add helpful console message
    console.log('🗓️ Events Calendar loaded successfully!');
    console.log('Available commands:');
    console.log('- debugEvents() - View all loaded events');
    console.log('- refreshCalendar() - Manually refresh from database');
    console.log('- Ctrl+N - Add new event');
    console.log('- Ctrl+R - Refresh calendar');
    console.log('- ESC - Close modals');

    </script>


    {{-- Content Management Script  --}}

        <script>
        // Keep Content Management menu open when on announcements page
        document.addEventListener('DOMContentLoaded', function() {
            // Find the Content Management collapse element
            const contentManagementCollapse = document.getElementById('contentManagement');
            
            if (contentManagementCollapse) {
                // Add Bootstrap's 'show' class to keep it expanded
                contentManagementCollapse.classList.add('show');
                
                // Find the parent li element and add 'active' class
                const parentLi = contentManagementCollapse.closest('li');
                if (parentLi) {
                    parentLi.classList.add('active');
                }
                
                // Find the toggle link and set aria-expanded to true
                const toggleLink = document.querySelector('[data-toggle="collapse"][href="#contentManagement"]');
                if (toggleLink) {
                    toggleLink.setAttribute('aria-expanded', 'true');
                }
            }
        });
        </script>
    {{-- Content Management Script --}}
@endsection
