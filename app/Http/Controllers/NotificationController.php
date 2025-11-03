<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class NotificationController extends Controller
{
    const ADMIN_ID = 1; // ✅ Admin always has ID 1

    /**
     * ==========================
     * 🔔 ADMIN NOTIFICATIONS
     * ==========================
     */
    public function adminIndex()
    {
        $notifications = Notification::where('user_id', self::ADMIN_ID)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.notifications', compact('notifications'));
    }

    public function clearAdminNotifications(Request $request)
    {
        Notification::where('user_id', self::ADMIN_ID)->delete();

        // If this is an AJAX request return JSON, otherwise redirect back
        if ($request->wantsJson() || $request->isXmlHttpRequest()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'All admin notifications cleared.');
    }

    public function markAdminAsRead(Request $request, $id)
    {
        $updated = Notification::where('user_id', self::ADMIN_ID)
            ->where('id', $id)
            ->update(['is_read' => true]);

        if ($request->ajax()) {
            return response()->json(['success' => (bool) $updated]);
        }

        return back()->with('success', 'Notification marked as read.');
    }

    public function getUnreadCount()
    {
        $count = Notification::where('user_id', self::ADMIN_ID)
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }


    /**
     * ==========================
     * 👤 USER NOTIFICATIONS
     * ==========================
     */
    public function userIndex()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $unreadCount = $notifications->where('is_read', false)->count();

        return view('user.notifications', compact('notifications', 'unreadCount'));
    }

    public function clearUserNotifications()
    {
        Notification::where('user_id', Auth::id())->delete();
        return back()->with('success', 'All notifications cleared.');
    }

    public function markUserAsRead($id)
    {
        Notification::where('id', $id)
            ->where('user_id', Auth::id())
            ->update(['is_read' => true]);

        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * ==========================
     * 📩 AJAX – FETCHING ALL NOTIFICATIONS
     * ==========================
     */
    public function getNotifications()
{
    if (!Auth::check()) {
        return response()->json([]);
    }

    $userId = Auth::id();

    $notifications = Notification::where('user_id', $userId)
        ->orderBy('created_at', 'desc')
        ->get();

    $notifications->transform(function ($n) {
        $n->type = $n->type ?? 'Booking';
        $n->priority = $n->priority ?? 'normal';
        return $n;
    });

    return response()->json($notifications);
}


    /**
     * ✅ AJAX – Mark single notification as read
     */
    public function ajaxMarkAsRead($id)
    {
        $updated = Notification::where('id', $id)
            ->whereIn('user_id', [Auth::id(), self::ADMIN_ID])
            ->update(['is_read' => true]);

        return response()->json(['success' => (bool) $updated]);
    }

    /**
     * ✅ AJAX – Delete a notification
     */
    public function ajaxDelete($id)
    {
        $deleted = Notification::where('id', $id)
            ->whereIn('user_id', [Auth::id(), self::ADMIN_ID])
            ->delete();

        return response()->json(['success' => (bool) $deleted]);
    }

    /**
     * ✅ Helper – Create booking notification for user
     */
    public static function createBookingNotification($booking)
    {
        $statusMessages = [
            'Accepted'  => 'accepted',
            'Declined'  => 'declined',
            'Cancelled' => 'cancelled',
            'Completed' => 'completed',
        ];

        if (!isset($statusMessages[$booking->status])) return;

        Notification::create([
            'user_id' => $booking->user_id,
            'title'   => "Booking {$booking->status}",
            'message' => "Your booking for {$booking->school_name} on {$booking->lesson_date} has been {$statusMessages[$booking->status]}.",
            'is_read' => false,
        ]);
    }

    public static function notifyBoth($userId, $titleAdmin, $msgAdmin, $titleUser, $msgUser)
{
    Notification::insert([
        [
            'user_id' => self::ADMIN_ID,
            'title'   => $titleAdmin,
            'message' => $msgAdmin,
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'user_id' => $userId,
            'title'   => $titleUser,
            'message' => $msgUser,
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
}
}
