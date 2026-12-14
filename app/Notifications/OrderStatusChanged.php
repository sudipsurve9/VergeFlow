<?php

namespace App\Notifications;

use App\Models\Order;
use App\Services\TenantContext;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Order $order,
        public string $oldStatus,
        public string $newStatus
    ) {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $store = TenantContext::client()?->company_name ?? config('app.name', 'VergeFlow');

        return (new MailMessage)
            ->subject($store.': Your order status has changed')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('The status of your order #'.($this->order->order_number ?? $this->order->id).' has changed.')
            ->line('Previous status: '.ucfirst($this->oldStatus))
            ->line('New status: '.ucfirst($this->newStatus))
            ->action('View Order', url('/orders/'.$this->order->getKey()))
            ->line('If you have any questions, contact our support team.')
            ->salutation('Thank you for shopping with '.$store.'.');
    }
}
