<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\DocumentRequest;

class DocumentRequestSubmittedAdmin extends Notification
{
    use Queueable;

    public $documentRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct(DocumentRequest $documentRequest)
    {
        $this->documentRequest = $documentRequest;
    }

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
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        $transactionId = $this->documentRequest->tracking_number;
        $user = $this->documentRequest->resident;

        return [
            'type' => 'document_request_submitted',
            'title' => 'New Document Request',
            'message' => "A new document request ({$transactionId}) for {$this->documentRequest->document_type} has been submitted by {$user->first_name} {$user->last_name}.",
            'link' => url('/documents'), // Admin route to view documents
            'transaction_id' => $transactionId,
        ];
    }
}
