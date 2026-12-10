<?php

namespace App\Notifications;

use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Note;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;


class NotePublished extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Note $note)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your note has been published')
            ->line('Your note was saved: ' . $this->note->description)
            ->action('View note', url('/notes/' . $this->note->id));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'note_id' => $this->note->id,
            'description' => $this->note->description,
        ];
    }
}
