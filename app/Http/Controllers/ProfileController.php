<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule; // Penting buat validasi email unik

class ProfileController extends Controller
{
    // Tampilkan Form Edit Profil
    public function edit()
    {
        $user = Auth::user();
        return view('front.profile_edit', compact('user'));
    }

    // Simpan Data Profil
    public function update(Request $request)
    {
        $user = Auth::user();

        // 1. VALIDASI DATA
        $request->validate([
            'name'         => 'required|string|max:255',
            // Email harus unik, tapi abaikan (ignore) id user yang sedang login
            'email'        => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone_number' => 'required|numeric',
            'avatar'       => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        // 2. UPDATE DATA TEXT
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone_number = $request->phone_number;

        // 3. UPDATE AVATAR (Jika ada upload baru)
        if ($request->hasFile('avatar')) {
            // Hapus foto lama jika ada
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            // Simpan foto baru
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        // 4. SIMPAN KE DATABASE
        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}