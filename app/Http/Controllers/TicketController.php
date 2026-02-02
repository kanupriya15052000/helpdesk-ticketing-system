<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Events\TicketCreated;
use App\Http\Requests\StoreTicketRequest;

class TicketController extends Controller
{
     public function index()
    {
        $tickets = Ticket::where('user_id', auth()->id())
        ->latest()
        ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(StoreTicketRequest $request)
    {
       $ticket = Ticket::create(array_merge(
        $request->validated(),
        ['user_id' => auth()->id()]
    ));
        // BONUS: event dispatch (later section)
        // event(new TicketCreated($ticket));

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket created!');
    }

    public function show(Ticket $ticket)
    {
        abort_unless($ticket->user_id === auth()->id(), 403);

        $ticket->load(['responses.admin']);
        return view('tickets.show', compact('ticket'));
    }
}
