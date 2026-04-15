<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminRequestController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'reason' => 'nullable|string|max:255'
        ]);

        AdminRequest::create([
            'user_id' => Auth::id(),
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return back()->with('success','Request admin berhasil dikirim');
    }

    public function index()
    {
        $requests = AdminRequest::with('user')->latest()->get();

        return view('superadmin.admin_requests', compact('requests'));
    }

    public function approve($id)
    {
        $requestAdmin = AdminRequest::findOrFail($id);

        $user = User::find($requestAdmin->user_id);
        $user->role = 'admin';
        $user->save();

        $requestAdmin->status = 'approved';
        $requestAdmin->save();

        return back()->with('success','User berhasil dijadikan admin');
    }

    public function reject($id)
    {
        $requestAdmin = AdminRequest::findOrFail($id);

        $requestAdmin->status = 'rejected';
        $requestAdmin->save();

        return back()->with('success','Request ditolak');
    }
}
