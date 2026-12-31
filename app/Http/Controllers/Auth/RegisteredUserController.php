<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Bonus;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:owner,tenant'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        if ($user->isOwner()) {
            $defaultBonuses = [
                [
                    'name' => 'WiFi 24 Jam',
                    'icon' => 'wifi',
                    'description' => 'Koneksi internet stabil untuk kerja jarak jauh dan perkuliahan.',
                ],
                [
                    'name' => 'Pendingin Ruangan (AC)',
                    'icon' => 'ac',
                    'description' => 'AC diservis berkala agar kamar tetap sejuk.',
                ],
                [
                    'name' => 'Kamar Mandi Dalam',
                    'icon' => 'bath',
                    'description' => 'Privasi terjaga dengan fasilitas kamar mandi di dalam unit.',
                ],
                [
                    'name' => 'Kasur Springbed',
                    'icon' => 'bed',
                    'description' => 'Kasur nyaman lengkap dengan bantal dan seprai.',
                ],
                [
                    'name' => 'Lemari Pakaian',
                    'icon' => 'wardrobe',
                    'description' => 'Lemari penyimpanan pakaian dua pintu di dalam kamar.',
                ],
            ];

            foreach ($defaultBonuses as $bonus) {
                Bonus::create([
                    'user_id' => $user->id,
                    'name' => $bonus['name'],
                    'icon' => $bonus['icon'],
                    'description' => $bonus['description'],
                    'image' => null,
                ]);
            }
        }

        event(new Registered($user));

        Auth::login($user);

        if ($user->isManager()) {
            return redirect(route('dashboard', absolute: false));
        }

        return redirect(route('front.index', absolute: false));
    }
}
