<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Worker;
use App\Services\BookingService;
use Illuminate\Http\Request;

class WorkerController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index(Request $request)
    {
        $workers = $this->bookingService->getWorkers($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Workers fetched successfully.',
            'data' => $workers
        ]);
    }

    public function show(Worker $worker)
    {
        return response()->json([
            'success' => true,
            'message' => 'Worker details fetched.',
            'data' => $worker->load('user')
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        if ($user->role->name !== 'worker') {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $validatedData = $request->validate([
            'skills' => 'sometimes|required|array',
            'hourly_rate' => 'sometimes|required|numeric|min:0',
            'location' => 'sometimes|required|string|max:255',
            'availability_status' => 'sometimes|required|in:available,busy',
        ]);

        $worker = $user->worker;
        if (!$worker) {
            $worker = Worker::create(array_merge($validatedData, ['user_id' => $user->id]));
        } else {
            $worker->update($validatedData);
        }

        return response()->json([
            'success' => true,
            'message' => 'Worker profile updated.',
            'data' => $worker
        ]);
    }
}
