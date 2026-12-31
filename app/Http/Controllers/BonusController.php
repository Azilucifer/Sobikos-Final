<?php

namespace App\Http\Controllers;

use App\Models\Bonus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BonusController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $bonuses = Bonus::when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->get();

        return view('admin.bonuses.index', compact('bonuses'));
    }

    public function create()
    {
        $availableIcons = Bonus::availableIcons();

        return view('admin.bonuses.create', compact('availableIcons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'icon'        => ['nullable', 'string', Rule::in(array_keys(Bonus::availableIcons()))],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp', 'max:2048'],
            'description' => ['required', 'string'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('bonuses', 'public')
            : null;

        Bonus::create([
            'user_id'     => Auth::id(),
            'name'        => $validated['name'],
            'icon'        => $validated['icon'] ?? Bonus::resolveDefaultIcon($validated['name']),
            'image'       => $imagePath,
            'description' => $validated['description'],
        ]);

        return redirect()->route('bonuses.index')
            ->with('success', 'Fasilitas kamar berhasil ditambahkan.');
    }

    public function edit(Bonus $bonus)
    {
        if (! Auth::user()->ownsOrIsAdmin($bonus->user_id)) {
            abort(403, 'Fasilitas ini bukan milik Anda.');
        }

        $availableIcons = Bonus::availableIcons();

        return view('admin.bonuses.edit', compact('bonus', 'availableIcons'));
    }

    public function update(Request $request, Bonus $bonus)
    {
        if (! Auth::user()->ownsOrIsAdmin($bonus->user_id)) {
            abort(403, 'Fasilitas ini bukan milik Anda.');
        }

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'icon'        => ['nullable', 'string', Rule::in(array_keys(Bonus::availableIcons()))],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp', 'max:2048'],
            'description' => ['required', 'string'],
        ]);

        $payload = [
            'name'        => $validated['name'],
            'icon'        => $validated['icon'] ?? ($bonus->icon ?: Bonus::resolveDefaultIcon($validated['name'])),
            'description' => $validated['description'],
        ];

        if ($request->hasFile('image')) {
            if ($bonus->image) {
                Storage::disk('public')->delete($bonus->image);
            }
            $payload['image'] = $request->file('image')->store('bonuses', 'public');
        }

        $bonus->update($payload);

        return redirect()->route('bonuses.index')
            ->with('success', 'Fasilitas kamar berhasil diperbarui.');
    }

    public function destroy(Bonus $bonus)
    {
        if (! Auth::user()->ownsOrIsAdmin($bonus->user_id)) {
            abort(403, 'Fasilitas ini bukan milik Anda.');
        }

        if ($bonus->image) {
            Storage::disk('public')->delete($bonus->image);
        }

        $bonus->delete();

        return redirect()->route('bonuses.index')
            ->with('success', 'Fasilitas kamar berhasil dihapus.');
    }
}
