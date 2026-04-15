<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        // Get user statistics
        $totalRentals = $user->rentals()->count();
        $activeRentals = $user->rentals()->where('status', 'active')->count();
        $completedRentals = $user->rentals()->where('status', 'returned')->count();
        $totalSpent = $user->rentals()->where('status', 'returned')->sum('total_cost');
        
        // Get recent rentals
        $recentRentals = $user->rentals()
            ->with('tool')
            ->latest()
            ->limit(10)
            ->get();
        
        // Get pending rentals
        $pendingRentals = $user->rentals()
            ->where('approval_status', 'pending')
            ->with('tool')
            ->latest()
            ->get();
        
        return view('users.show', compact(
            'user', 
            'totalRentals', 
            'activeRentals', 
            'completedRentals', 
            'totalSpent',
            'recentRentals',
            'pendingRentals'
        ));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:user,admin,super_admin',
            'avatar' => 'nullable|image|max:2048',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        // Handle avatar
        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        // Handle remove avatar
        if ($request->has('remove_avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = null;
        }

        // Handle password
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Handle email verification
        if ($request->has('verify_email')) {
            $data['email_verified_at'] = now();
        }

        // Handle active status
        $data['is_active'] = $request->has('is_active');

        $user->update($data);

        return redirect()->route('users.show', $user->id)
            ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Toggle user active status.
     */
    public function toggleStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'Status user berhasil diubah.');
    }

    /**
     * Verify user email.
     */
    public function verifyEmail(User $user)
    {
        $user->update(['email_verified_at' => now()]);
        return back()->with('success', 'Email user berhasil diverifikasi.');
    }
}