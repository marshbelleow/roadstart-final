<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Booking;
use App\Models\Lesson;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\NotificationController;

class AdminDashboardController extends Controller
{
    // ============================
    // 🏠 ADMIN OVERVIEW (Dashboard)
    // ============================
    public function index()
{
    // ==============================
    // ✅ Basic KPIs
    // ==============================
    $totalUsers = User::whereNull('role')->orWhere('role', '!=', 'admin')->count();
    $lessonsBooked  = Booking::count();
    $activeBookings = Booking::whereIn('status', ['Accepted', 'Pending'])->count();

// ==============================
// 🧮 Realistic Monthly Deltas (robust)
// ==============================
$now = now();
$thisMonthStart = $now->copy()->startOfMonth();
$lastMonthStart = $now->copy()->subMonth()->startOfMonth();
$lastMonthEnd   = $now->copy()->subMonth()->endOfMonth();

// Helper: compute percent delta robustly
$computeDelta = function (int $current, int $previous, array $fallbackSeries = []) {
    // clamp helper
    $clamp = function ($v, $min = -999, $max = 999) {
        return max($min, min($max, $v));
    };

    // If we have a previous value, do normal percent change
    if ($previous > 0) {
        $pct = round((($current - $previous) / $previous) * 100);
        return (int)$clamp($pct);
    }

    // previous == 0: try fallback average (e.g., last 3 months)
    if (!empty($fallbackSeries)) {
        $avg = (int) round(array_sum($fallbackSeries) / count($fallbackSeries));
        if ($avg > 0) {
            $pct = round((($current - $avg) / $avg) * 100);
            return (int)$clamp($pct);
        }
    }

    // No baseline at all: if current == 0 => 0%, else return 100% as "new activity"
    return $current > 0 ? 100 : 0;
};

// --- Users (Realistic Growth) ---
$usersThisMonth = User::where(function($q) {
    $q->whereNull('role')->orWhere('role', '!=', 'admin');
})->whereBetween('created_at', [$thisMonthStart, $now])->count();

$usersLastMonth = User::where(function($q) {
    $q->whereNull('role')->orWhere('role', '!=', 'admin');
})->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();


// fallback: counts for the 3 months before last month (so we can compute a rolling avg if last month is 0)
$usersPrev3 = User::where(function($q) {
        $q->whereNull('role')->orWhere('role', '!=', 'admin');
    })
    ->whereBetween('created_at', [$now->copy()->subMonths(4)->startOfMonth(), $lastMonthEnd])
    ->selectRaw('YEAR(created_at) as y, MONTH(created_at) as m, COUNT(*) as cnt')
    ->groupBy('y','m')
    ->orderBy('y','asc')->orderBy('m','asc')
    ->pluck('cnt')
    ->toArray();


$totalUsersDelta = $computeDelta($usersThisMonth, $usersLastMonth, $usersPrev3);

// --- Lessons Booked ---
$lessonsThisMonth = Booking::whereBetween('created_at', [$thisMonthStart, $now])->count();
$lessonsLastMonth = Booking::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();

$lessonsPrev3 = Booking::whereBetween('created_at', [$now->copy()->subMonths(4)->startOfMonth(), $lastMonthEnd])
    ->selectRaw('YEAR(created_at) as y, MONTH(created_at) as m, COUNT(*) as cnt')
    ->groupBy('y','m')
    ->pluck('cnt')
    ->toArray();

$lessonsBookedDelta = $computeDelta($lessonsThisMonth, $lessonsLastMonth, $lessonsPrev3);

// --- Active Bookings (Accepted|Pending) ---
$activeThisMonth = Booking::whereIn('status', ['Accepted', 'Pending'])
    ->whereBetween('created_at', [$thisMonthStart, $now])
    ->count();

$activeLastMonth = Booking::whereIn('status', ['Accepted', 'Pending'])
    ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
    ->count();

$activePrev3 = Booking::whereIn('status', ['Accepted', 'Pending'])
    ->whereBetween('created_at', [$now->copy()->subMonths(4)->startOfMonth(), $lastMonthEnd])
    ->selectRaw('YEAR(created_at) as y, MONTH(created_at) as m, COUNT(*) as cnt')
    ->groupBy('y','m')
    ->pluck('cnt')
    ->toArray();

$activeBookingsDelta = $computeDelta($activeThisMonth, $activeLastMonth, $activePrev3);


// --- Lessons Booked ---
$lessonsThisMonth = Booking::whereBetween('created_at', [$thisMonthStart, $now])->count();
$lessonsLastMonth = Booking::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();

if ($lessonsLastMonth == 0 && $lessonsThisMonth > 0) {
    $lessonsBookedDelta = 100;
} elseif ($lessonsLastMonth == 0 && $lessonsThisMonth == 0) {
    $lessonsBookedDelta = 0;
} else {
    $lessonsBookedDelta = round((($lessonsThisMonth - $lessonsLastMonth) / $lessonsLastMonth) * 100);
}

// --- Active Bookings ---
$activeThisMonth = Booking::whereIn('status', ['Accepted', 'Pending'])
    ->whereBetween('created_at', [$thisMonthStart, $now])
    ->count();
$activeLastMonth = Booking::whereIn('status', ['Accepted', 'Pending'])
    ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
    ->count();

if ($activeLastMonth == 0 && $activeThisMonth > 0) {
    $activeBookingsDelta = 100;
} elseif ($activeLastMonth == 0 && $activeThisMonth == 0) {
    $activeBookingsDelta = 0;
} else {
    $activeBookingsDelta = round((($activeThisMonth - $activeLastMonth) / $activeLastMonth) * 100);
}

    // ==============================
    // ✅ Status counts
    // ==============================
    $statusCounts = Booking::selectRaw('status, COUNT(*) as count')
        ->groupBy('status')
        ->pluck('count', 'status');

    $confirmedCount = $statusCounts['Accepted'] ?? 0;
    $pendingCount   = $statusCounts['Pending'] ?? 0;
    $rejectedCount  = $statusCounts['Declined'] ?? 0;
    $cancelledCount = $statusCounts['Cancelled'] ?? 0;
    $completedCount = $statusCounts['Completed'] ?? 0;

    // ==============================
    // ✅ Weekly stats (Mon–Sun)
    // ==============================
    $weeklyBookings = [
        'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        'data' => collect(range(0, 6))->map(function ($i) {
            $day = now()->startOfWeek()->addDays($i);
            return Booking::whereDate('created_at', $day)->count();
        }),
    ];

    // ==============================
    // ✅ Lesson distribution
    // ==============================
    $lessonDistribution = [
        'labels' => ['Practical', 'Theoretical'],
        'data' => [
            Booking::where('lesson_type', 'like', 'practical%')->count(),
            Booking::where('lesson_type', 'theoretical')->count(),
        ],
    ];

    // ==============================
    // ✅ Admin notifications
    // ==============================
    $adminId = NotificationController::ADMIN_ID;

$unreadNotifications = Notification::where('user_id', $adminId)
    ->latest()
    ->take(10)
    ->get();

$unreadCount = $unreadNotifications->count();

$notifications = Notification::where('user_id', $adminId)
    ->latest()
    ->take(10)
    ->get();

    // ==============================
    // 🔹 Return view with deltas
    // ==============================
    return view('admin.dashboard', compact(
        'totalUsers',
        'totalUsersDelta',
        'activeBookings',
        'activeBookingsDelta',
        'lessonsBooked',
        'lessonsBookedDelta',
        'confirmedCount',
        'pendingCount',
        'rejectedCount',
        'cancelledCount',
        'completedCount',
        'weeklyBookings',
        'lessonDistribution',
        'notifications',
        'unreadNotifications',
        'unreadCount'
    ));
}

    // =========================================
    // 📌 BOOKING MANAGEMENT (Admin Subpage)
    // =========================================
    public function bookingManagement(Request $request)
    {
        $search = $request->input('search');

        $bookings = Booking::with('user')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('firstname', 'like', "%{$search}%")
                                  ->orWhere('lastname', 'like', "%{$search}%");
                    })
                    ->orWhere('school_name', 'like', "%{$search}%")
                    ->orWhere('lesson_type', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        $statusCounts = Booking::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('admin.booking-management', [
            'bookings'        => $bookings,
            'confirmedCount'  => $statusCounts['Accepted'] ?? 0,
            'pendingCount'    => $statusCounts['Pending'] ?? 0,
            'rejectedCount'   => $statusCounts['Declined'] ?? 0,
            'cancelledCount'  => $statusCounts['Cancelled'] ?? 0,
            'completedCount'  => $statusCounts['Completed'] ?? 0,
            'search'          => $search,
        ]);
    }

    public function getBookingKPIs()
    {
        $statusCounts = Booking::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return response()->json([
            'confirmed' => $statusCounts['Accepted'] ?? 0,
            'pending'   => $statusCounts['Pending'] ?? 0,
            'rejected'  => $statusCounts['Declined'] ?? 0,
            'cancelled' => $statusCounts['Cancelled'] ?? 0,
            'completed' => $statusCounts['Completed'] ?? 0,
        ]);
    }

    // ============================
    // ✅ UPDATE BOOKING STATUS + NOTIFY
    // ============================
    public function updateBookingStatus(Request $request, $id)
{
    $booking = Booking::with('user')->findOrFail($id);
    $newStatus = $request->input('status');

    $booking->update(['status' => $newStatus]);

    // ✅ Build messages
    $userMessage = "Your booking for {$booking->school_name} on {$booking->lesson_date} has been {$newStatus}.";
    $adminMessage = "{$booking->user->firstname} {$booking->user->lastname}'s booking was marked as {$newStatus}.";

    // ✅ Notify both admin + user
    NotificationController::notifyBoth(
        $booking->user_id, 
        "Booking {$newStatus}",   // Admin title
        $adminMessage,            // Admin message
        "Booking {$newStatus}",   // User title
        $userMessage              // User message
    );

    // ✅ Updated KPI data for AJAX response
    $statusCounts = Booking::selectRaw('status, COUNT(*) as count')
        ->groupBy('status')
        ->pluck('count', 'status');

    return response()->json([
        'success' => true,
        'status'  => $newStatus,
        'kpis' => [
            'confirmed' => $statusCounts['Accepted'] ?? 0,
            'pending'   => $statusCounts['Pending'] ?? 0,
            'rejected'  => $statusCounts['Declined'] ?? 0,
            'cancelled' => $statusCounts['Cancelled'] ?? 0,
            'completed' => $statusCounts['Completed'] ?? 0,
        ],
    ]);
}

    // =========================================
    // 👤 USER MANAGEMENT (Admin Subpage)
    // =========================================
    public function userManagement(Request $request)
    {
        $search = $request->input('search');

        $users = User::where(function ($q) {
        $q->whereNull('role')->orWhere('role', '!=', 'admin');
    })
    ->withCount('bookings')
    ->with(['bookings' => function ($q) {
        $q->latest();
    }])
    ->paginate(10);

        $schoolStats = Booking::selectRaw('school_name, COUNT(DISTINCT user_id) as count')
            ->groupBy('school_name')
            ->pluck('count', 'school_name');

        return view('admin.user-management', [
            'users'             => $users,
            'search'            => $search,
            'upsCount'          => $schoolStats['UPS Driving School'] ?? 0,
            'bakersfieldCount'  => $schoolStats['Bakersfield Driving Academy'] ?? 0,
            'pdiCount'          => $schoolStats['PDI Driving Institute'] ?? 0,
            'bluechipCount'     => $schoolStats['Blue Chip Driving School'] ?? 0,
        ]);
    }

public function markNotificationRead($id)
{
    $notif = Notification::where('user_id', NotificationController::ADMIN_ID)
        ->where('id', $id)
        ->first();

    if ($notif) {
        $notif->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false]);
}

public function deleteNotification($id)
{
    $notif = Notification::where('user_id', NotificationController::ADMIN_ID)
        ->where('id', $id)
        ->first();

    if ($notif) {
        $notif->delete();
        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false]);
}

public function clearNotifications()
{
    $deleted = Notification::where('user_id', NotificationController::ADMIN_ID)->delete();

    return response()->json(['success' => $deleted > 0]);
}

public function viewUser($id)
{
    $user = User::with('bookings')->findOrFail($id);
    return view('admin.user-view', compact('user'));
}

public function deleteUser($id)
{
    $user = User::findOrFail($id);

    // Optional: delete bookings too
    Booking::where('user_id', $id)->delete();

    $user->delete();

    return redirect()->route('admin.user-management')->with('success', 'User and related bookings deleted.');
}


}
