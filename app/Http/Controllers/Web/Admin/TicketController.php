<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Admin\TicketStatusRequest;
use App\Models\Ticket;
use App\Repositories\TicketRepository;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(protected TicketRepository $ticketRepo) {}

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'email', 'phone', 'date_from', 'date_to']);
        $tickets = $this->ticketRepo->filter($filters);
        return view('admin.tickets.index', compact('tickets', 'filters'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('customer', 'media');
        return view('admin.tickets.show', compact('ticket'));
    }

    public function updateStatus(TicketStatusRequest $request, Ticket $ticket)
    {
        $ticket->update([
            'status' => $request->status,
            'responded_at' => $request->status === 'processed' ? now() : null,
        ]);
        return redirect()->back()->with('success', 'Статус обновлён');
    }
}
