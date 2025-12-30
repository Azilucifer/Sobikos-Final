<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Bonus; // <--- JANGAN LUPA IMPORT INI
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:owner,tenant'], // Validasi role
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // --- MULAI LOGIC: DATA SEEDING (BONUS OTOMATIS) ---
        // Kita cek dulu: Apakah yang daftar ini OWNER?
        // Kalau Tenant (Penyewa), jangan dikasih fasilitas default.
        if ($request->role === 'owner') {
            
            $defaultBonuses = [
                [
                    'name' => 'Free WiFi 24 Jam',
                    'description' => 'Koneksi internet ngebut cocok untuk WFH dan streaming.',
                    'image' => 'bonuses/default_bonus.jpg', // Pastikan file ini ada di storage!
                ],
                [
                    'name' => 'AC Dingin',
                    'description' => 'AC rutin diservis setiap 3 bulan sekali, dingin maksimal.',
                    'image' => 'bonuses/default_bonus.jpg',
                ],
                [
                    'name' => 'Kamar Mandi Dalam',
                    'description' => 'Privasi terjaga dengan kamar mandi di dalam kamar.',
                    'image' => 'bonuses/default_bonus.jpg',
                ],
                [
                    'name' => 'Kasur Springbed',
                    'description' => 'Tidur nyenyak dengan kasur berkualitas hotel.',
                    'image' => 'bonuses/default_bonus.jpg',
                ],
                [
                    'name' => 'Lemari Pakaian',
                    'description' => 'Lemari kayu jati 2 pintu untuk menyimpan pakaian.',
                    'image' => 'bonuses/default_bonus.jpg',
                ],
            ];

            foreach ($defaultBonuses as $bonus) {
                Bonus::create([
                    'user_id'     => $user->id, // Set pemiliknya ke User Baru ini
                    'name'        => $bonus['name'],
                    'description' => $bonus['description'],
                    'image'       => $bonus['image'],
                ]);
            }
        }
        // --- SELESAI LOGIC BONUS OTOMATIS ---

        event(new Registered($user));

        Auth::login($user);

        // LOGIKA PENGARAHAN (REDIRECT):
        if ($user->role === 'owner') {
            return redirect(route('dashboard', absolute: false));
        }

        return redirect(route('front.index', absolute: false));
    }
}