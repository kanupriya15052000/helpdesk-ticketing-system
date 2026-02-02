<?php

namespace App\Listeners;

use App\Events\TicketCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\User;
use App\Notifications\NewTicketNotification;

class NotifyAdminsOfNewTicket
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TicketCreated $event): void
    {
        User::query()
            ->where('role', 'admin')
            ->get()
            ->each(fn ($admin) => $admin->notify(new NewTicketNotification($event->ticket)));
 
    }
}
