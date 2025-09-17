<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AnnouncementsController extends Controller
{
    /**
     * Display the announcements calendar page
     */
    public function index()
    {
        return view('pages.admin.announcements');
    }

    /**
     * Get all announcements data for the calendar
     */
    public function getData()
    {
        try {
            $announcements = Announcement::orderBy('start_date', 'asc')
                          ->orderBy('start_time', 'asc')
                          ->get();

            return response()->json([
                'success' => true,
                'data' => $announcements,
                'message' => 'Announcements loaded successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading announcements: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load announcements'
            ], 500);
        }
    }

    /**
     * Store a new announcement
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
            $announcement = Announcement::create([
                'title' => $request->title,
                'description' => $request->description,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date ?: $request->start_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'color' => $request->color,
                'user_id' => auth()->id(), // Track who created the announcement
            ]);

            return response()->json([
                'success' => true,
                'data' => $announcement,
                'message' => 'Announcement created successfully'
            ], 201);
        } catch (\Exception $e) {
            Log::error('Error creating announcement: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create announcement'
            ], 500);
        }
    }

    /**
     * Update an existing announcement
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
            $announcement = Announcement::findOrFail($id);

            $announcement->update([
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
                'data' => $announcement->fresh(),
                'message' => 'Announcement updated successfully'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Announcement not found'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error updating announcement: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update announcement'
            ], 500);
        }
    }

    /**
     * Delete an announcement
     */
    public function destroy($id)
    {
        try {
            $announcement = Announcement::findOrFail($id);
            $announcementTitle = $announcement->title;
            
            $announcement->delete();

            return response()->json([
                'success' => true,
                'message' => "Announcement '{$announcementTitle}' deleted successfully"
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Announcement not found'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error deleting announcement: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete announcement'
            ], 500);
        }
    }

    /**
     * Get upcoming announcements (next 7 days)
     */
    public function upcoming()
    {
        try {
            $startDate = Carbon::today();
            $endDate = Carbon::today()->addDays(7);

            $announcements = Announcement::whereBetween('start_date', [$startDate, $endDate])
                          ->orderBy('start_date', 'asc')
                          ->orderBy('start_time', 'asc')
                          ->get();

            return response()->json([
                'success' => true,
                'data' => $announcements,
                'message' => 'Upcoming announcements loaded successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading upcoming announcements: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load upcoming announcements'
            ], 500);
        }
    }

    /**
     * Get today's announcements
     */
    public function today()
    {
        try {
            $today = Carbon::today()->format('Y-m-d');

            $announcements = Announcement::whereDate('start_date', '<=', $today)
                          ->whereDate('end_date', '>=', $today)
                          ->orderBy('start_time', 'asc')
                          ->get();

            return response()->json([
                'success' => true,
                'data' => $announcements,
                'message' => "Today's announcements loaded successfully"
            ]);
        } catch (\Exception $e) {
            Log::error("Error loading today's announcements: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => "Failed to load today's announcements"
            ], 500);
        }
    }

    /**
     * Search announcements by title or description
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
            
            $announcements = Announcement::where('title', 'LIKE', "%{$query}%")
                          ->orWhere('description', 'LIKE', "%{$query}%")
                          ->orderBy('start_date', 'asc')
                          ->orderBy('start_time', 'asc')
                          ->get();

            return response()->json([
                'success' => true,
                'data' => $announcements,
                'message' => "Found {$announcements->count()} announcements matching '{$query}'"
            ]);
        } catch (\Exception $e) {
            Log::error('Error searching announcements: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to search announcements'
            ], 500);
        }
    }

    /**
     * Get announcements for a specific month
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

            // Get announcements that fall within or overlap with this month
            $announcements = Announcement::where(function ($query) use ($startDate, $endDate) {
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
                'data' => $announcements,
                'message' => "Announcements for {$startDate->format('F Y')} loaded successfully",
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
     * Get announcements statistics
     */
    public function getStatistics()
    {
        try {
            $totalAnnouncements = Announcement::count();
            $upcomingAnnouncements = Announcement::where('start_date', '>=', Carbon::today())->count();
            $pastAnnouncements = Announcement::where('end_date', '<', Carbon::today())->count();
            $todayAnnouncements =Announcement::whereDate('start_date', '<=', Carbon::today())
                                ->whereDate('end_date', '>=', Carbon::today())
                                ->count();

            // Announcements by color
            $announcementsByColor = Announcement::selectRaw('color, COUNT(*) as count')
                                 ->groupBy('color')
                                 ->get()
                                 ->pluck('count', 'color');

            // Monthly announcement counts for current year
            $monthlyAnnouncements = Announcement::selectRaw('MONTH(start_date) as month, COUNT(*) as count')
                                 ->whereYear('start_date', Carbon::now()->year)
                                 ->groupBy('month')
                                 ->get()
                                 ->pluck('count', 'month');

            return response()->json([
                'success' => true,
                'data' => [
                    'total_announcements' => $totalAnnouncements,
                    'upcoming_announcements' => $upcomingAnnouncements,
                    'past_announcements' => $pastAnnouncements,
                    'today_announcements' => $todayAnnouncements,
                    'announcements_by_color' => $announcementsByColor,
                    'monthly_announcements' => $monthlyAnnouncements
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