<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use App\Models\BoardingHouseImage;
use App\Models\Category;
use App\Models\City;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BoardingHouseController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $boardingHouses = BoardingHouse::with(['city', 'category'])
            ->withCount(['rooms', 'images'])
            ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
            ->latest()
            ->get();

        return view('admin.boarding_houses.index', compact('boardingHouses'));
    }

    public function create()
    {
        $cities = City::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $areaLabels = BoardingHouseImage::AREA_LABELS;

        return view('admin.boarding_houses.create', compact('cities', 'categories', 'areaLabels'));
    }

    public function store(Request $request)
    {
        $maxGallery = BoardingHouseImage::MAX_PER_BOARDING_HOUSE;

        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'thumbnail'        => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'city_id'          => ['required', 'integer', 'exists:cities,id'],
            'category_id'      => ['required', 'integer', 'exists:categories,id'],
            'description'      => ['required', 'string'],
            'house_rules'      => ['nullable', 'string'],
            'additional_fees'  => ['nullable', 'string'],
            'address'          => ['required', 'string'],
            'latitude'         => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'        => ['nullable', 'numeric', 'between:-180,180'],
            'gallery_images'   => ['nullable', 'array', "max:{$maxGallery}"],
            'gallery_images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'gallery_labels'   => ['nullable', 'array'],
            'gallery_labels.*' => ['nullable', 'string', 'max:60'],
        ], [
            'gallery_images.max' => "Maksimal {$maxGallery} foto galeri per properti kos.",
        ]);

        $thumbnailPath = $request->file('thumbnail')->store('boarding_houses', 'public');

        $boardingHouse = BoardingHouse::create([
            'name'        => $validated['name'],
            'slug'        => BoardingHouse::generateUniqueSlug($validated['name']),
            'thumbnail'   => $thumbnailPath,
            'city_id'     => $validated['city_id'],
            'category_id' => $validated['category_id'],
            'description' => $validated['description'],
            'house_rules' => $validated['house_rules'] ?? null,
            'additional_fees' => $validated['additional_fees'] ?? null,
            'address'     => $validated['address'],
            'latitude'    => $validated['latitude'] ?? null,
            'longitude'   => $validated['longitude'] ?? null,
            'user_id'     => Auth::id(),
        ]);

        $this->storeGalleryUploads(
            $boardingHouse,
            $request->file('gallery_images', []),
            $request->input('gallery_labels', [])
        );

        return redirect()->route('boarding-houses.index')
            ->with('success', 'Properti kos berhasil ditambahkan.');
    }

    public function edit(BoardingHouse $boardingHouse)
    {
        if (! Auth::user()->ownsOrIsAdmin($boardingHouse->user_id)) {
            abort(403, 'Anda tidak berhak mengubah properti kos ini.');
        }

        $boardingHouse->load('images');
        $cities = City::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $areaLabels = BoardingHouseImage::AREA_LABELS;

        return view('admin.boarding_houses.edit', compact('boardingHouse', 'cities', 'categories', 'areaLabels'));
    }

    public function update(Request $request, BoardingHouse $boardingHouse)
    {
        if (! Auth::user()->ownsOrIsAdmin($boardingHouse->user_id)) {
            abort(403, 'Anda tidak berhak mengubah properti kos ini.');
        }

        $maxGallery = BoardingHouseImage::MAX_PER_BOARDING_HOUSE;

        $validated = $request->validate([
            'name'                      => ['required', 'string', 'max:255'],
            'thumbnail'                 => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'city_id'                   => ['required', 'integer', 'exists:cities,id'],
            'category_id'               => ['required', 'integer', 'exists:categories,id'],
            'description'               => ['required', 'string'],
            'house_rules'               => ['nullable', 'string'],
            'additional_fees'           => ['nullable', 'string'],
            'address'                   => ['required', 'string'],
            'latitude'                  => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'                 => ['nullable', 'numeric', 'between:-180,180'],
            'delete_gallery_ids'        => ['nullable', 'array'],
            'delete_gallery_ids.*'      => ['integer'],
            'existing_gallery_labels'   => ['nullable', 'array'],
            'existing_gallery_labels.*' => ['nullable', 'string', 'max:60'],
            'gallery_images'            => ['nullable', 'array', "max:{$maxGallery}"],
            'gallery_images.*'          => ['image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'gallery_labels'            => ['nullable', 'array'],
            'gallery_labels.*'          => ['nullable', 'string', 'max:60'],
        ], [
            'gallery_images.max' => "Maksimal {$maxGallery} foto galeri per properti kos.",
        ]);

        $deleteIds = collect($validated['delete_gallery_ids'] ?? [])->map(fn ($id) => (int) $id)->all();
        $existingToKeep = $boardingHouse->images()->whereNotIn('id', $deleteIds)->count();
        $newFiles = $request->file('gallery_images', []);

        if (($existingToKeep + count($newFiles)) > $maxGallery) {
            return back()
                ->withErrors(['gallery_images' => "Total foto galeri melebihi batas maksimal {$maxGallery} foto per properti kos."])
                ->withInput();
        }

        $payload = [
            'name'        => $validated['name'],
            'city_id'     => $validated['city_id'],
            'category_id' => $validated['category_id'],
            'description'     => $validated['description'],
            'house_rules'     => $validated['house_rules'] ?? null,
            'additional_fees' => $validated['additional_fees'] ?? null,
            'address'         => $validated['address'],
            'latitude'        => $validated['latitude'] ?? null,
            'longitude'       => $validated['longitude'] ?? null,
        ];

        if ($validated['name'] !== $boardingHouse->name) {
            $payload['slug'] = BoardingHouse::generateUniqueSlug($validated['name'], $boardingHouse->id);
        }

        if ($request->hasFile('thumbnail')) {
            if ($boardingHouse->thumbnail) {
                Storage::disk('public')->delete($boardingHouse->thumbnail);
            }
            $payload['thumbnail'] = $request->file('thumbnail')->store('boarding_houses', 'public');
        }

        $boardingHouse->update($payload);

        if (! empty($deleteIds)) {
            $toDelete = $boardingHouse->images()->whereIn('id', $deleteIds)->get();
            foreach ($toDelete as $img) {
                Storage::disk('public')->delete($img->image);
                $img->delete();
            }
        }

        $existingLabels = $request->input('existing_gallery_labels', []);
        if (! empty($existingLabels)) {
            foreach ($boardingHouse->images()->get() as $img) {
                if (array_key_exists($img->id, $existingLabels)) {
                    $label = trim((string) $existingLabels[$img->id]);
                    $img->update(['label' => $label !== '' ? $label : null]);
                }
            }
        }

        $this->storeGalleryUploads(
            $boardingHouse,
            $newFiles,
            $request->input('gallery_labels', []),
            (int) $boardingHouse->images()->max('sort_order') + 1
        );

        return redirect()->route('boarding-houses.index')
            ->with('success', 'Data kos berhasil diperbarui.');
    }

    public function destroy(BoardingHouse $boardingHouse)
    {
        if (! Auth::user()->ownsOrIsAdmin($boardingHouse->user_id)) {
            abort(403, 'Anda tidak berhak menghapus properti kos ini.');
        }

        $hasActiveBookings = Transaction::where('boarding_house_id', $boardingHouse->id)
            ->whereIn('payment_status', ['pending', 'paid'])
            ->exists();

        if ($hasActiveBookings) {
            return redirect()->route('boarding-houses.index')
                ->with('error', 'Kos tidak dapat dihapus karena masih memiliki transaksi aktif atau menunggu konfirmasi.');
        }

        if ($boardingHouse->thumbnail) {
            Storage::disk('public')->delete($boardingHouse->thumbnail);
        }

        foreach ($boardingHouse->images as $img) {
            Storage::disk('public')->delete($img->image);
        }

        $boardingHouse->delete();

        return redirect()->route('boarding-houses.index')
            ->with('success', 'Properti kos berhasil dihapus.');
    }

    private function storeGalleryUploads(BoardingHouse $boardingHouse, array $files, array $labels = [], int $startOrder = 0): void
    {
        foreach (array_values($files) as $idx => $file) {
            $path = $file->store('boarding_houses/gallery', 'public');
            $rawLabel = trim((string) ($labels[$idx] ?? ''));
            $boardingHouse->images()->create([
                'image'      => $path,
                'label'      => $rawLabel !== '' ? $rawLabel : 'Tampak Luar',
                'sort_order' => $startOrder + $idx,
            ]);
        }
    }
}
