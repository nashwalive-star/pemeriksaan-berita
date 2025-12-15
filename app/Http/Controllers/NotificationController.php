<?php

namespace App\Http\Controllers;

use App\Models\BeritaAcara;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    //

    public function read(Notification $notification)
    {
        // Security check
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak');
        }

        // Mark as read
        if (!$notification->is_read) {
            $notification->update([
                'is_read' => true,
            ]);
        }

        // Redirect ke URL tujuan (jika ada)
        if ($notification->url) {
            return redirect($notification->url);
        }

        return redirect()->route('admin.notifications');
    }

    /**
     * Hapus notifikasi
     */
    public function destroy(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak');
        }

        $notification->delete();

        return back()->with('success', 'Notifikasi berhasil dihapus');
    }

    public function index()
    {
        $user = auth()->user();

        $notifications = BeritaAcara::with('creator')
            ->where('created_by', $user->id)
            ->whereIn('status', ['signed', 'final'])
            ->latest()
            ->get();

        return view('notifications.index', compact('notifications'));
    }
}
