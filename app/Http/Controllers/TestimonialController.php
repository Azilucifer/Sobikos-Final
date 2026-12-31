<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $testimonials = Testimonial::with(['boardingHouse', 'user'])
            ->when(! $user->isAdmin(), function ($query) use ($user) {
                $query->whereHas('boardingHouse', fn ($q) => $q->where('user_id', $user->id));
            })
            ->latest()
            ->get();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function destroy(Testimonial $testimonial)
    {
        if (! Auth::user()->ownsOrIsAdmin($testimonial->boardingHouse->user_id)) {
            abort(403, 'Anda tidak berhak menghapus ulasan ini.');
        }

        $testimonial->delete();

        return redirect()->route('testimonials.index')
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}
