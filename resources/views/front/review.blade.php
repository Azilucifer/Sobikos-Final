@extends('layouts.front')

@section('title', (isset($existingTestimonial) ? 'Ubah Ulasan' : 'Tulis Ulasan') . ' — SobiKos')

@section('content')
    <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold tracking-tight text-foreground">
                {{ isset($existingTestimonial) ? 'Perbarui ulasan masa sewa' : 'Tulis ulasan penghuni' }}
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Bagikan penilaian jujur mengenai kenyamanan kamar dan fasilitas properti ini.
            </p>
        </div>

        <x-ui.card class="p-6 sm:p-8 flex flex-col gap-6">
            {{-- Ringkasan Properti --}}
            <div class="flex items-center gap-4 rounded-lg border border-border bg-secondary/50 p-4">
                <img src="{{ Storage::url($transaction->boardingHouse->thumbnail) }}" alt="{{ $transaction->boardingHouse->name }}" class="size-14 rounded-lg object-cover border border-border shrink-0">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-foreground truncate">{{ $transaction->boardingHouse->name }}</h2>
                    <p class="text-xs text-muted-foreground truncate mt-0.5">{{ $transaction->room->name }} &bull; Kode {{ $transaction->code }}</p>
                </div>
            </div>

            <form action="{{ route('front.booking.save_review', $transaction->id) }}" method="POST" class="flex flex-col gap-6"
                  x-data="{ rating: {{ (int) (old('rating') ?? ($existingTestimonial->rating ?? 5)) }} }">
                @csrf

                <fieldset class="flex flex-col gap-2">
                    <legend class="text-sm font-medium text-foreground mb-1">Tingkat kepuasan (1 sampai 5)</legend>
                    <div class="grid grid-cols-5 gap-2">
                        @for($i = 1; $i <= 5; $i++)
                            <label class="cursor-pointer">
                                <input type="radio" name="rating" value="{{ $i }}" class="sr-only" x-model.number="rating" required>
                                <div class="min-h-11 rounded-lg border px-2 py-2.5 flex flex-col items-center justify-center gap-1 transition-colors"
                                     :class="rating >= {{ $i }} ? 'border-primary bg-accent text-accent-foreground' : 'border-input bg-card text-muted-foreground hover:bg-secondary'">
                                    <svg class="size-4 fill-current" :class="rating >= {{ $i }} ? 'text-amber-500' : 'text-stone-300'" viewBox="0 0 20 20" aria-hidden="true">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                    </svg>
                                    <span class="text-xs font-medium tabular-nums">{{ $i }}</span>
                                </div>
                            </label>
                        @endfor
                    </div>
                    @error('rating')
                        <p class="text-xs font-medium text-destructive">{{ $message }}</p>
                    @enderror
                </fieldset>

                <x-ui.field name="content" label="Ulasan pengalaman menghuni" for="content" hint="Maksimal 500 karakter.">
                    <x-ui.textarea
                        id="content"
                        name="content"
                        rows="4"
                        maxlength="500"
                        placeholder="Tuliskan kondisi kebersihan kamar, lingkungan, dan kesesuaian fasilitas..."
                        required
                    >{{ old('content') ?? ($existingTestimonial->content ?? '') }}</x-ui.textarea>
                </x-ui.field>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                    <x-ui.button type="submit" class="flex-1">
                        {{ isset($existingTestimonial) ? 'Simpan perubahan ulasan' : 'Kirim ulasan' }}
                    </x-ui.button>
                    <x-ui.button href="{{ route('front.my_bookings') }}" variant="outline">
                        Kembali ke pesanan
                    </x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection
