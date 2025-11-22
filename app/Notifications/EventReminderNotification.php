<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EventReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */

    /*  Event $event jest automatycznie zadeklarowaną właściwością klasy EventController.
        Konstruktor __construct otrzymuje automatycznie wstrzykniętą instancję klasy Event o nazwie $event.

        Ta składnia pomaga uprościć i skrócić kod, eliminując potrzebę ręcznej deklaracji i przypisywania tej 
        właściwości w konstruktorze. Jest to jedna z nowości wprowadzonych w PHP 8.0.
    */
    public function __construct(public Event $event)
    {
        
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line('Reminder: You have an upcoming event')
                    ->action('View Event', route('events.show', $this->event->id))
                    ->line(
                        "The event {$this->event->name} starts at {$this->event->start_time}"
                    );
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'event_id' => $this->event->id,
            'event_name' => $this->event->name,
            'event_start_time' => $this->event->start_time,
        ];
    }
}
