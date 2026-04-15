<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Worker;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function bookWorker(array $data, int $customerId)
    {
        $worker = Worker::findOrFail($data['worker_id']);

        if ($worker->availability_status !== 'available') {
            throw ValidationException::withMessages([
                'worker_id' => ['The selected worker is currently busy.'],
            ]);
        }

        $totalPrice = $worker->hourly_rate * $data['booked_hours'];

        $booking = Booking::create([
            'customer_id' => $customerId,
            'worker_id' => $worker->id,
            'booked_hours' => $data['booked_hours'],
            'total_price' => $totalPrice,
            'status' => 'pending',
            'scheduled_date' => $data['scheduled_date'],
        ]);

        return $booking;
    }

    public function updateBookingStatus(Booking $booking, string $status, int $workerUserId = null)
    {
        if ($workerUserId && $booking->worker->user_id !== $workerUserId) {
            throw ValidationException::withMessages([
                'status' => ['Un-authorized to update this booking status.'],
            ]);
        }

        $booking->update(['status' => $status]);

        if ($status === 'accepted') {
            $booking->worker->update(['availability_status' => 'busy']);
        } elseif (in_array($status, ['completed', 'cancelled', 'rejected'])) {
            $booking->worker->update(['availability_status' => 'available']);
        }

        return $booking;
    }

    public function getWorkers(array $filters = [])
    {
        $query = Worker::with('user');

        if (isset($filters['skill'])) {
            $query->whereJsonContains('skills', $filters['skill']);
        }

        if (isset($filters['min_rate'])) {
            $query->where('hourly_rate', '>=', $filters['min_rate']);
        }

        if (isset($filters['max_rate'])) {
            $query->where('hourly_rate', '<=', $filters['max_rate']);
        }

        if (isset($filters['availability'])) {
            $query->where('availability_status', $filters['availability']);
        }

        if (isset($filters['location'])) {
            $query->where('location', 'like', '%' . $filters['location'] . '%');
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }
}
