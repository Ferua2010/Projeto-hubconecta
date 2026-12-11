<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::query()
            ->with(['member', 'room', 'items'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($request->filled('room_id'), fn ($q) => $q->where('room_id', $request->query('room_id')))
            ->orderByDesc('date')->orderBy('start_time')
            ->paginate(15);

        return BookingResource::collection($bookings);
    }

    public function show(Booking $booking)
    {
        return new BookingResource($booking->load(['member', 'room', 'items']));
    }

    public function store(BookingRequest $request, BookingService $service)
    {
        $booking = $service->save($request->validated());

        return (new BookingResource($booking))->response()->setStatusCode(201);
    }
}
