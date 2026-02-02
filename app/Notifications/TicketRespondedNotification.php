<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use App\Models\Response;
use App\Models\Ticket;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketRespondedNotification extends Notification
{
    use Queueable;

   public function __construct(public Ticket $ticket, public Response $response) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'ticket_id' => $this->ticket->id,
            'response_id' => $this->response->id,
            'message' => $this->response->message,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your ticket has a new response')
            ->line('Your ticket "'.$this->ticket->subject.'" has a new admin response.')
            ->action('View Ticket', route('tickets.show', $this->ticket));
    }
   
}
