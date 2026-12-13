<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * ==================================================
     * MENAMPILKAN NOTIFIKASI CUSTOMER
     * ==================================================
     */
    public function index(): View
    {
        $user = auth()->user();

        // Mengambil notifikasi milik pengguna yang login.
        // Notifikasi terbaru ditampilkan terlebih dahulu.
        $notifications = $user->notifications()
            ->latest()
            ->paginate(15);

        // Menghitung seluruh notifikasi yang belum dibaca.
        $unreadCount = $user->unreadNotifications()->count();

        return view(
            'mealora.customer.notifications.index',
            compact(
                'notifications',
                'unreadCount'
            )
        );
    }


    /**
     * ==================================================
     * MENANDAI SATU NOTIFIKASI SEBAGAI SUDAH DIBACA
     * ==================================================
     */
    public function markRead(string $notification): RedirectResponse
    {
        $user = auth()->user();

        // Hanya mengambil notifikasi milik pengguna login.
        // Notifikasi milik pengguna lain tidak dapat diakses.
        $notificationData = $user->notifications()
            ->where('id', $notification)
            ->firstOrFail();

        // Menandai notifikasi sebagai sudah dibaca.
        $notificationData->markAsRead();

        return back()->with(
            'success',
            'Notifikasi berhasil ditandai sebagai sudah dibaca.'
        );
    }


    /**
     * ==================================================
     * MENANDAI SEMUA NOTIFIKASI SEBAGAI SUDAH DIBACA
     * ==================================================
     */
    public function markAllRead(): RedirectResponse
    {
        $user = auth()->user();

        // Memperbarui hanya notifikasi yang belum dibaca.
        $user->unreadNotifications()->update([
            'read_at' => now(),
        ]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil ditandai sebagai sudah dibaca.'
        );
    }
}