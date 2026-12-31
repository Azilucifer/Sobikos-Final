<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use App\Models\Category;
use App\Models\City;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index(Request $request)
    {
        $cities = City::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        $search = trim((string) $request->query('q', ''));
        $cityFilter = $request->query('city');
        $categoryFilter = $request->query('category');
        $sort = (string) $request->query('sort', 'latest');

        $query = BoardingHouse::with(['city', 'category', 'rooms'])
            ->withCount([
                'rooms',
                'rooms as available_rooms_count' => fn ($q) => $q->where('is_available', true),
            ])
            ->withMin('rooms', 'price_per_month');

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhereHas('city', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($cityFilter) {
            $query->whereHas('city', fn ($cq) => is_numeric($cityFilter)
                ? $cq->where('id', (int) $cityFilter)
                : $cq->where('slug', $cityFilter));
        }

        if ($categoryFilter) {
            $query->whereHas('category', fn ($catQ) => is_numeric($categoryFilter)
                ? $catQ->where('id', (int) $categoryFilter)
                : $catQ->where('slug', $categoryFilter));
        }

        match ($sort) {
            'price_asc'  => $query->orderByRaw('COALESCE(rooms_min_price_per_month, 999999999) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(rooms_min_price_per_month, 0) DESC'),
            'available'  => $query->orderByDesc('available_rooms_count')->latest(),
            default      => $query->latest(),
        };

        $boardingHouses = $query->paginate(9)->withQueryString();

        $testimonials = Testimonial::with(['boardingHouse', 'user'])
            ->latest()
            ->take(4)
            ->get();

        $totalProperties = BoardingHouse::count();
        $totalCities = City::count();

        return view('front.index', compact(
            'cities',
            'categories',
            'boardingHouses',
            'testimonials',
            'totalProperties',
            'totalCities',
            'search',
            'cityFilter',
            'categoryFilter',
            'sort'
        ));
    }

    public function details($slug)
    {
        $boardingHouse = BoardingHouse::where('slug', $slug)
            ->with(['rooms.bonuses', 'category', 'city', 'testimonials.user'])
            ->firstOrFail();

        return view('front.details', compact('boardingHouse'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $boardingHouses = BoardingHouse::where('category_id', $category->id)
            ->with(['city', 'category', 'rooms'])
            ->withCount([
                'rooms',
                'rooms as available_rooms_count' => fn ($q) => $q->where('is_available', true),
            ])
            ->withMin('rooms', 'price_per_month')
            ->latest()
            ->paginate(9);

        return view('front.category', compact('category', 'boardingHouses'));
    }

    public function map(Request $request)
    {
        $cities = City::orderBy('name')->get();
        $cityFilter = $request->query('city');

        $boardingHouses = BoardingHouse::with(['city', 'category'])
            ->withCount([
                'rooms',
                'rooms as available_rooms_count' => fn ($q) => $q->where('is_available', true),
            ])
            ->withMin('rooms', 'price_per_month')
            ->when($cityFilter, function ($query) use ($cityFilter) {
                $query->whereHas('city', fn ($cq) => is_numeric($cityFilter)
                    ? $cq->where('id', (int) $cityFilter)
                    : $cq->where('slug', $cityFilter));
            })
            ->latest()
            ->get();

        return view('front.map', compact('boardingHouses', 'cities', 'cityFilter'));
    }
}
