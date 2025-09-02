<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class EventsController extends Controller
{
    /**
     * Display the events calendar page
     */
    public function index()
    {
        return view('pages.admin.events');
    }

    /**
     * Get all events data for the calendar
     */
    public function getData()
    {
        try {
            $events = Event::orderBy('start_date', 'asc')
                          ->orderBy('start_time', 'asc')
                          ->get();

            return response()->json([
                'success' => true,
                'data' => $events,
                'message' => 'Events loaded successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading events: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load events'
            ], 500);
        }
    }

    /**
     * Store a new event
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'color' => 'required|integer|min:1|max:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $event = Event::create([
                'title' => $request->title,
                'description' => $request->description,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date ?: $request->start_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'color' => $request->color,
                'user_id' => auth()->id(), // Track who created the event
            ]);

            return response()->json([
                'success' => true,
                'data' => $event,
                'message' => 'Event created successfully'
            ], 201);
        } catch (\Exception $e) {
            Log::error('Error creating event: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create event'
            ], 500);
        }
    }

    /**
     * Update an existing event
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'color' => 'required|integer|min:1|max:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $event = Event::findOrFail($id);

            $event->update([
                'title' => $request->title,
                'description' => $request->description,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date ?: $request->start_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'color' => $request->color,
            ]);

            return response()->json([
                'success' => true,
                'data' => $event->fresh(),
                'message' => 'Event updated successfully'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error updating event: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update event'
            ], 500);
        }
    }

    /**
     * Delete an event
     */
    public function destroy($id)
    {
        try {
            $event = Event::findOrFail($id);
            $eventTitle = $event->title;
            
            $event->delete();

            return response()->json([
                'success' => true,
                'message' => "Event '{$eventTitle}' deleted successfully"
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error deleting event: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete event'
            ], 500);
        }
    }

    /**
     * Get upcoming events (next 7 days)
     */
    public function upcoming()
    {
        try {
            $startDate = Carbon::today();
            $endDate = Carbon::today()->addDays(7);

            $events = Event::whereBetween('start_date', [$startDate, $endDate])
                          ->orderBy('start_date', 'asc')
                          ->orderBy('start_time', 'asc')
                          ->get();

            return response()->json([
                'success' => true,
                'data' => $events,
                'message' => 'Upcoming events loaded successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading upcoming events: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load upcoming events'
            ], 500);
        }
    }

    /**
     * Get today's events
     */
    public function today()
    {
        try {
            $today = Carbon::today()->format('Y-m-d');

            $events = Event::whereDate('start_date', '<=', $today)
                          ->whereDate('end_date', '>=', $today)
                          ->orderBy('start_time', 'asc')
                          ->get();

            return response()->json([
                'success' => true,
                'data' => $events,
                'message' => "Today's events loaded successfully"
            ]);
        } catch (\Exception $e) {
            Log::error("Error loading today's events: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => "Failed to load today's events"
            ], 500);
        }
    }

    /**
     * Search events by title or description
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|min:1|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $query = $request->get('query');
            
            $events = Event::where('title', 'LIKE', "%{$query}%")
                          ->orWhere('description', 'LIKE', "%{$query}%")
                          ->orderBy('start_date', 'asc')
                          ->orderBy('start_time', 'asc')
                          ->get();

            return response()->json([
                'success' => true,
                'data' => $events,
                'message' => "Found {$events->count()} events matching '{$query}'"
            ]);
        } catch (\Exception $e) {
            Log::error('Error searching events: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to search events'
            ], 500);
        }
    }

    /**
     * Get events for a specific month
     */
    public function getMonthData($year, $month)
    {
        $validator = Validator::make([
            'year' => $year,
            'month' => $month
        ], [
            'year' => 'required|integer|min:2020|max:2030',
            'month' => 'required|integer|min:1|max:12'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid year or month',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $startDate = Carbon::create($year, $month, 1)->startOfMonth();
            $endDate = Carbon::create($year, $month, 1)->endOfMonth();

            // Get events that fall within or overlap with this month
            $events = Event::where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                      ->orWhereBetween('end_date', [$startDate, $endDate])
                      ->orWhere(function ($subQuery) use ($startDate, $endDate) {
                          $subQuery->where('start_date', '<=', $startDate)
                                   ->where('end_date', '>=', $endDate);
                      });
            })
            ->orderBy('start_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();

            return response()->json([
                'success' => true,
                'data' => $events,
                'message' => "Events for {$startDate->format('F Y')} loaded successfully",
                'month_info' => [
                    'year' => $year,
                    'month' => $month,
                    'month_name' => $startDate->format('F'),
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'days_in_month' => $endDate->day
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading month data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load month data'
            ], 500);
        }
    }

    /**
     * Get events statistics
     */
    public function getStatistics()
    {
        try {
            $totalEvents = Event::count();
            $upcomingEvents = Event::where('start_date', '>=', Carbon::today())->count();
            $pastEvents = Event::where('end_date', '<', Carbon::today())->count();
            $todayEvents = Event::whereDate('start_date', '<=', Carbon::today())
                                ->whereDate('end_date', '>=', Carbon::today())
                                ->count();

            // Events by color
            $eventsByColor = Event::selectRaw('color, COUNT(*) as count')
                                 ->groupBy('color')
                                 ->get()
                                 ->pluck('count', 'color');

            // Monthly event counts for current year
            $monthlyEvents = Event::selectRaw('MONTH(start_date) as month, COUNT(*) as count')
                                 ->whereYear('start_date', Carbon::now()->year)
                                 ->groupBy('month')
                                 ->get()
                                 ->pluck('count', 'month');

            return response()->json([
                'success' => true,
                'data' => [
                    'total_events' => $totalEvents,
                    'upcoming_events' => $upcomingEvents,
                    'past_events' => $pastEvents,
                    'today_events' => $todayEvents,
                    'events_by_color' => $eventsByColor,
                    'monthly_events' => $monthlyEvents
                ],
                'message' => 'Statistics loaded successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading statistics: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load statistics'
            ], 500);
        }
    }
}