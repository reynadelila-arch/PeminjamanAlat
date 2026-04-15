<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // LIST NOTIF USER LOGIN
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('notifications.index', compact('notifications'));
    }

    // SIMPAN NOTIF BARU
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required',
            'message' => 'required'
        ]);

        Notification::create([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'message' => $request->message,
            'is_read' => false
        ]);

        return back()->with('success','Notifikasi berhasil dikirim');
    }

    // TANDAI SUDAH DIBACA
    public function markAsRead(Notification $notification)
    {
        $notification->update(['is_read' => true]);
        return back();
    }

    // HAPUS NOTIF
    public function destroy(Notification $notification)
    {
        $notification->delete();
        return back()->with('success','Notifikasi dihapus');
    }
}
