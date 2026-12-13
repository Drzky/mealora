<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusNotification extends Notification
{
    use Queueable;

    protected Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Channel pengiriman notifikasi.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Data notifikasi yang disimpan ke database.
     */
    public function toArray(object $notifiable): array
    {
        $statusLabels = [
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Pesanan Diterima',
            'preparing' => 'Sedang Disiapkan',
            'ready' => 'Siap Diambil Driver',
            'picked_up' => 'Sedang Diantar',
            'delivered' => 'Pesanan Telah Diterima',
            'completed' => 'Pesanan Selesai',
            'rejected' => 'Pesanan Ditolak',
            'cancelled' => 'Pesanan Dibatalkan',
        ];

        $status = $this->order->status;

        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'status' => $status,
            'status_label' => $statusLabels[$status] ?? ucfirst($status),
            'title' => 'Pembaruan Pesanan',
            'message' => 'Pesanan #' . $this->order->order_number
                . ' sekarang berstatus '
                . ($statusLabels[$status] ?? ucfirst($status)) . '.',
        ];
    }
}