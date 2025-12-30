<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <--- WAJIB ADA

class TestimonialController extends Controller
{
    // HANYA MELIHAT DAFTAR REVIEW MILIK KOS SENDIRI
    public function index()
    {
        // REVISI ACCESS RIGHT ✅
        // Kita gunakan whereHas untuk memfilter testimonial berdasarkan pemilik boarding house
        $testimonials = Testimonial::with(['boardingHouse', 'user'])
            ->whereHas('boardingHouse', function($query) {
                $query->where('user_id', Auth::id());
            })
            ->latest()
            ->get();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    // ADMIN CUMA BOLEH HAPUS REVIEW DI KOS MILIKNYA SENDIRI
    public function destroy(Testimonial $testimonial)
    {
        // KEAMANAN: Cek apakah review ini ada di kos milik user yang login?
        if ($testimonial->boardingHouse->user_id != Auth::id()) {
            abort(403, 'Anda tidak berhak menghapus testimoni ini.');
        }

        $testimonial->delete();
        
        return redirect()->route('testimonials.index')->with('success', 'Testimoni berhasil dihapus.');
    }
}