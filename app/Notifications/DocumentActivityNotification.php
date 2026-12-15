<?php

namespace App\Notifications;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DocumentActivityNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Document $document,
        public string $action,
        public string $message,
        public ?string $actorName = null,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification stored in the database.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'document_id' => $this->document->document_id,
            'document_no' => $this->document->document_no,
            'title'       => $this->document->title,
            'action'      => $this->action,
            'status'      => $this->document->status,
            'actor_name'  => $this->actorName,
            'message'     => $this->message,
            'url'         => route('documents.show', $this->document->document_id),
        ];
    }
}

