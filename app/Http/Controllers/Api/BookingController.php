<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->role->name === 'worker') {
            $bookings = Booking::where('worker_id', $user->worker->id)->with('customer')->latest()->paginate(10);
        } else {
            $bookings = Booking::where('customer_id', $user->id)->with('worker.user')->latest()->paginate(10);
        }

        return response()->json([
            'success' => true,
            'message' => 'Bookings fetched successfully.',
            'data' => $bookings
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'worker_id' => 'required|exists:workers,id',
            'booked_hours' => 'required|integer|min:1',
            'scheduled_date' => 'required|date|after:now',
        ]);

        $booking = $this->bookingService->bookWorker($validatedData, $request->user()->id);

        return response()->json([
            'success' => true,
            'message' => 'Worker booked successfully.',
            'data' => $booking->load('worker.user')
        ], 201);
    }

    public function update(Request $request, Booking $booking)
    {
        $validatedData = $request->validate([
            'status' => 'required|string|in:accepted,rejected,completed,cancelled',
        ]);

        $user = $request->user();
        $workerUserId = $user->role->name === 'worker' ? $user->id : null;

        try {
            $updatedBooking = $this->bookingService->updateBookingStatus($booking, $validatedData['status'], $workerUserId);

            return response()->json([
                'success' => true,
                'message' => 'Booking status updated.',
                'data' => $updatedBooking
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function show(Booking $booking)
    {
        $user = auth()->user();
        if ($booking->customer_id !== $user->id && $booking->worker->user_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Booking details fetched.',
            'data' => $booking->load('customer', 'worker.user')
        ]);
    }
}
