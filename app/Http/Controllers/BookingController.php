<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Show all bookings for the authenticated user.
     */
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.bookings.index', compact('bookings'));
    }

    /**
     * Store a new booking record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_name'       => 'nullable|string|max:255',
            'registration_type' => 'required|string|in:myself,someoneElse',
            'first_name'        => 'nullable|string|max:255',
            'last_name'         => 'nullable|string|max:255',
            'email'             => 'nullable|email|max:255',
            'dob'               => 'nullable|date',
            'phone'             => 'nullable|string|max:20',
            'license_code'      => 'nullable|string|max:50',
            'lesson_type'       => 'nullable|string|max:255',
            'vehicle_type'      => 'nullable|string|max:255',
            'lesson_package'    => 'nullable|string|max:255',
            'transmission'      => 'nullable|string|max:255',
            'car_type'          => 'nullable|string|max:255',
            'motor_type'        => 'nullable|string|max:255',
            'lesson_date'       => 'nullable|string|max:255',
            'lesson_time'       => 'nullable|string|max:255',
            'duration'          => 'nullable|string|max:255',
            'location'          => 'nullable|string|max:255',
            'mode_of_lesson'    => 'nullable|string|max:255',
            'price'             => 'nullable|numeric|min:0',
            'notes'             => 'nullable|string',
        ]);

        $validated['registration_type'] = $validated['registration_type'] ?? 'myself';

        // Autofill when booking for self
        if ($validated['registration_type'] === 'myself') {
            $user = Auth::user();
            $validated['first_name'] = $user->firstname ?? $validated['first_name'];
            $validated['last_name']  = $user->lastname ?? $validated['last_name'];
            $validated['email']      = $user->email ?? $validated['email'];
        }

        // Hide mode_of_lesson when practical
        if (!empty($validated['lesson_type']) &&
            in_array($validated['lesson_type'], ['practical-car', 'practical-motorcycle'])) {
            $validated['mode_of_lesson'] = null;
        }

        $validated['user_id'] = Auth::id();
        $validated['status']  = 'Pending';

        $booking = Booking::create($validated);

        $lessonType = $this->formatLessonType($booking->lesson_type);

        // ✅ Notify ADMIN
        Notification::create([
            'user_id' => 1, // Admin
            'title' => 'New Booking Received',
            'message' => Auth::user()->firstname . ' ' . Auth::user()->lastname .
                ' has booked a ' . $lessonType .
                ' at ' . ($booking->lesson_time ?? 'N/A') .
                ' on ' . ($booking->lesson_date ?? now()->format('F j, Y')) . '.',
            'is_read' => false,
        ]);

        // ✅ Notify USER
        Notification::create([
            'user_id' => Auth::id(),
            'title' => 'Booking Submitted',
            'message' => 'You have successfully booked a ' . $lessonType .
                ' scheduled on ' . ($booking->lesson_date ?? 'N/A') .
                ' at ' . ($booking->lesson_time ?? 'N/A') . '.',
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'booking' => $booking,
        ]);
    }

    /**
     * Cancel a user's booking.
     */
    public function cancel($id)
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

        if (in_array(strtolower($booking->status), ['completed', 'cancelled'])) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        $booking->update(['status' => 'Cancelled']);

        $lessonType = $this->formatLessonType($booking->lesson_type);

        // ✅ Notify ADMIN
        Notification::create([
            'user_id' => 1,
            'title'   => 'Booking Cancelled',
            'message' => Auth::user()->firstname . ' ' . Auth::user()->lastname .
                ' has cancelled their ' . $lessonType .
                ' at ' . ($booking->lesson_time ?? 'N/A') .
                ' on ' . ($booking->lesson_date ?? 'N/A') .
                ($booking->school_name ? ' for ' . $booking->school_name : '') . '.',
            'is_read' => false,
        ]);

        // ✅ Notify USER
        Notification::create([
            'user_id' => Auth::id(),
            'title'   => 'Booking Cancelled',
            'message' => 'You have cancelled your ' . $lessonType .
                ' scheduled on ' . ($booking->lesson_date ?? 'N/A') .
                ' at ' . ($booking->lesson_time ?? 'N/A') . '.',
            'is_read' => false,
        ]);

        return back()->with('success', 'Booking has been cancelled.');
    }

    /**
     * Admin: Update booking status (Accept / Decline / Complete)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:Accepted,Declined,Completed',
            'reason' => 'nullable|string|max:500'
        ]);

        $booking = Booking::findOrFail($id);
        $booking->status = $request->status;
        $booking->save();

        $lessonType = $this->formatLessonType($booking->lesson_type);
        $userId = $booking->user_id;

        $notifications = [
            'Accepted' => [
                'title'   => 'Booking Accepted',
                'message' => 'Your booking for ' . $lessonType . ' on ' . $booking->lesson_date .
                    ' at ' . $booking->lesson_time . ' has been accepted.',
            ],
            'Declined' => [
                'title'   => 'Booking Declined',
                'message' => 'Your booking for ' . $lessonType . ' was declined.' .
                    ($request->reason ? ' Reason: ' . $request->reason : ''),
            ],
            'Completed' => [
                'title'   => 'Booking Completed',
                'message' => 'Your booking for ' . $lessonType . ' has been marked as completed.',
            ],
        ];

        // ✅ Notify USER only
        Notification::create([
            'user_id' => $userId,
            'title'   => $notifications[$request->status]['title'],
            'message' => $notifications[$request->status]['message'],
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking status updated and notification sent.'
        ]);
    }

    /**
     * Show booking history for the authenticated user.
     */
    public function history()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.history', [
            'bookings'  => $bookings,
            'total'     => $bookings->count(),
            'completed' => $bookings->where('status', 'Completed')->count(),
            'upcoming'  => $bookings->whereIn('status', ['Pending', 'Accepted'])->count(),
        ]);
    }

    /**
     * Delete a user's booking.
     */
    public function destroy($id)
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);
        $booking->delete();

        return redirect()->route('history')->with('success', 'Booking deleted successfully.');
    }

    /**
     * Get booking details (AJAX).
     */
    public function getDetails($id)
    {
        $booking = Booking::with('user')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return response()->json([
            'id'         => $booking->id,
            'school_name'=> $booking->school_name,
            'lesson_type'=> $booking->lesson_type,
            'lesson_date'=> $booking->lesson_date,
            'lesson_time'=> $booking->lesson_time,
            'duration'   => $booking->duration,
            'vehicle_type' => $booking->vehicle_type,
            'mode_of_lesson' => $booking->mode_of_lesson,
            'price'      => $booking->price,
            'status'     => $booking->status,
            'notes'      => $booking->notes,
            'user' => [
                'firstname' => $booking->user->firstname,
                'lastname'  => $booking->user->lastname,
                'email'     => $booking->user->email,
                'phone'     => $booking->phone,
            ],
        ]);
    }

    /**
     * Format lesson type text.
     */
    private function formatLessonType($type)
    {
        return match ($type) {
            'theoretical' => 'Theoretical Lesson',
            'practical-car' => 'Practical (Car) Lesson',
            'practical-motorcycle' => 'Practical (Motorcycle) Lesson',
            default => ucfirst($type ?? 'Lesson'),
        };
    }
}
