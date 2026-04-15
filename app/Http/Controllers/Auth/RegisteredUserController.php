<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Laravolt\Indonesia\Models\Province;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function create()
    {
        $provinces = Province::all();
        return view('auth.register', compact('provinces'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string|max:15',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],

            'province_code' => 'required|string',
            'city_code' => 'required|string',
            'district_code' => 'required|string',
            'village_code' => 'nullable|string',

            'address_detail' => 'required|string',
            'postal_code' => 'nullable|string',
            'latitude' => 'nullable',
            'longitude' => 'nullable',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        $user->addresses()->create($request->only([
            'province_code',
            'city_code',
            'district_code',
            'village_code',
            'address_detail',
            'postal_code',
            'latitude',
            'longitude',
        ]));

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
