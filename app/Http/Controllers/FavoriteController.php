<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $boardingHouses = Auth::user()
            ->favoriteBoardingHouses()
            ->with(['city', 'category', 'rooms'])
            ->withCount([
                'rooms',
                'rooms as available_rooms_count' => fn ($q) => $q->where('is_available', true),
                'testimonials',
            ])
            ->withMin('rooms', 'price_per_month')
            ->withAvg('testimonials', 'rating')
            ->latest('favorites.created_at')
            ->paginate(9);

        return view('front.favorites', compact('boardingHouses'));
    }

    public function toggle(BoardingHouse $boardingHouse)
    {
        $user = Auth::user();
        $result = $user->favoriteBoardingHouses()->toggle($boardingHouse->id);
        $attached = ! empty($result['attached']);

        return back()->with(
            'success',
            $attached
                ? "{$boardingHouse->name} disimpan ke daftar favorit."
                : "{$boardingHouse->name} dihapus dari daftar favorit."
        );
    }
}
