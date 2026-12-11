<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Http\Requests\BookingStatusRequest;
use App\Models\Booking;
use App\Models\CatalogItem;
use App\Models\Member;
use App\Models\Room;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(private BookingService $service)
    {
    }

    public function index(Request $request)
    {
        $bookings = Booking::query()
            ->with(['member', 'room']) // Eager Loading: evita N+1 na listagem
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($request->filled('room_id'), fn ($q) => $q->where('room_id', $request->query('room_id')))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('date', $request->query('date')))
            ->when($request->filled('search'), fn ($q) => $q->whereHas(
                'member', fn ($m) => $m->where('name', 'ilike', '%'.$request->query('search').'%')
            ))
            ->orderByDesc('date')->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        $rooms = Room::orderBy('name')->get();

        return view('bookings.index', compact('bookings', 'rooms'));
    }

    public function create()
    {
        return view('bookings.create', $this->formData(new Booking()));
    }

    public function store(BookingRequest $request)
    {
        $booking = $this->service->save($request->validated());

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Agendamento criado! Total: R$ '.number_format($booking->total, 2, ',', '.'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['member', 'room', 'items']);

        return view('bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        if (! $booking->isEditable()) {
            return redirect()->route('bookings.show', $booking)
                ->with('error', 'Agendamentos concluídos ou cancelados não podem ser editados.');
        }

        return view('bookings.edit', $this->formData($booking->load('items')));
    }

    public function update(BookingRequest $request, Booking $booking)
    {
        if (! $booking->isEditable()) {
            return redirect()->route('bookings.show', $booking)
                ->with('error', 'Agendamentos concluídos ou cancelados não podem ser editados.');
        }

        $this->service->save($request->validated(), $booking);

        return redirect()->route('bookings.show', $booking)->with('success', 'Agendamento atualizado!');
    }

    /** Troca rápida de status (inclui cancelamento). */
    public function updateStatus(BookingStatusRequest $request, Booking $booking)
    {
        $booking->update(['status' => $request->validated('status')]);

        return back()->with('success', 'Status alterado para "'.Booking::STATUSES[$booking->status].'".');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete(); // booking_items removidos em cascata

        return redirect()->route('bookings.index')->with('success', 'Agendamento excluído.');
    }

    private function formData(Booking $booking): array
    {
        return [
            'booking' => $booking,
            'members' => Member::orderBy('name')->get(['id', 'name']),
            'rooms'   => Room::where('active', true)->orderBy('name')->get(),
            'items'   => CatalogItem::where('status', 'ativo')->orderBy('category')->orderBy('name')->get(),
        ];
    }
}
