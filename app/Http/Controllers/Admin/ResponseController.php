<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreResponseRequest;
use App\Models\Ticket;
use App\Notifications\TicketRespondedNotification;
class ResponseController extends Controller
{
     public function store(StoreResponseRequest $request, Ticket $ticket)
    {
        $response = $ticket->responses()->create([
            'admin_id' => auth()->id(),
            'message'  => $request->validated()['message'],
        ]);

        // Bonus: notify ticket owner
        $ticket->user->notify(new TicketRespondedNotification($ticket, $response));

        // Optional: set status to pending on response (common helpdesk behavior)
        if ($ticket->status === 'open') {
            $ticket->update(['status' => 'pending']);
        }

        return back()->with('success', 'Response added.');
    }
}
