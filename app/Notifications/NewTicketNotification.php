<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewTicketNotification extends Notification
{
    use Queueable;

    public function __construct(public Ticket $ticket) {}

    public function via(object $notifiable): array
    {
        // keep 'database' by default; add 'mail' if you configure mail
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'ticket_id' => $this->ticket->id,
            'subject' => $this->ticket->subject,
            'user_id' => $this->ticket->user_id,
            'status' => $this->ticket->status,
        ];
    }

    // Optional if you enable mail
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New ticket created')
            ->line('A new support ticket was created: '.$this->ticket->subject)
            ->action('View Ticket', route('admin.tickets.show', $this->ticket));
    }
}
