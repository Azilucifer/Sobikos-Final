<?php

namespace App\Http\Controllers;

use App\Models\Bonus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth; // <--- WAJIB DITAMBAHKAN

class BonusController extends Controller
{
    public function index()
    {
        // REVISI ACCESS RIGHT ✅
        // Ganti ::all() jadi filter berdasarkan user_id
        $bonuses = Bonus::where('user_id', Auth::id())->get();
        
        return view('admin.bonuses.index', compact('bonuses'));
    }

    public function create()
    {
        return view('admin.bonuses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048',
            'description' => 'required|string',
        ]);

        $data = $request->all();

        // REVISI: Set Pemilik Fasilitas ke User yang Login
        $data['user_id'] = Auth::id(); 

        // Upload Gambar
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('bonuses', 'public');
        }

        Bonus::create($data);

        return redirect()->route('bonuses.index');
    }

    public function edit(Bonus $bonus)
    {
        // KEAMANAN: Cek kepemilikan
        if ($bonus->user_id != Auth::id()) {
            abort(403, 'Fasilitas ini bukan milik Anda.');
        }

        return view('admin.bonuses.edit', compact('bonus'));
    }

    public function update(Request $request, Bonus $bonus)
    {
        // KEAMANAN: Cek kepemilikan
        if ($bonus->user_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $data = $request->all();

        // Cek ganti gambar
        if ($request->hasFile('image')) {
            if ($bonus->image) {
                Storage::disk('public')->delete($bonus->image);
            }
            $data['image'] = $request->file('image')->store('bonuses', 'public');
        }

        $bonus->update($data);

        return redirect()->route('bonuses.index');
    }

    public function destroy(Bonus $bonus)
    {
        // KEAMANAN: Cek kepemilikan
        if ($bonus->user_id != Auth::id()) {
            abort(403);
        }

        if ($bonus->image) {
            Storage::disk('public')->delete($bonus->image);
        }
        $bonus->delete();
        return redirect()->route('bonuses.index');
    }
}