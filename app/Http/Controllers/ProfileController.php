<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information (including identity documents).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // Upload KTP / Kartu Pelajar
        if ($request->hasFile('identity_file') && $request->file('identity_file')->isValid()) {
            // Hapus file lama kalau ada
            if ($user->identity_file) {
                Storage::disk('public')->delete($user->identity_file);
            }
            $user->identity_file = $request->file('identity_file')
                ->store('profiles/identity', 'public');
        }

        // Upload Foto Diri
        if ($request->hasFile('self_photo') && $request->file('self_photo')->isValid()) {
            if ($user->self_photo) {
                Storage::disk('public')->delete($user->self_photo);
            }
            $user->self_photo = $request->file('self_photo')
                ->store('profiles/self_photo', 'public');
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Hapus file dokumen saat akun dihapus
        if ($user->identity_file) {
            Storage::disk('public')->delete($user->identity_file);
        }
        if ($user->self_photo) {
            Storage::disk('public')->delete($user->self_photo);
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}