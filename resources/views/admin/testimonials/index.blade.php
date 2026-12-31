@extends('layouts.admin')

@section('header', 'Ulasan penghuni')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-semibold text-foreground">Moderasi ulasan penghuni</h2>
            <p class="text-sm text-muted-foreground">Daftar penilaian dari penyewa pada properti kos Anda.</p>
        </div>
        <x-ui.badge variant="secondary" class="self-start sm:self-auto tabular-nums">
            {{ $testimonials->count() }} ulasan
        </x-ui.badge>
    </div>

    @if($testimonials->count() > 0)
        <x-ui.table>
            <thead class="bg-muted/60 border-b border-border text-xs text-muted-foreground">
                <tr>
                    <th scope="col" class="px-6 py-3.5 font-medium">Penghuni</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Properti kos</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Penilaian</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Isi ulasan</th>
                    <th scope="col" class="px-6 py-3.5 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($testimonials as $item)
                    <tr class="hover:bg-secondary/40 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <x-ui.avatar
                                    size="sm"
                                    :name="$item->user->name ?? 'Penghuni'"
                                    :src="$item->user && $item->user->avatar ? Storage::url($item->user->avatar) : null"
                                />
                                <span class="font-medium text-foreground">{{ $item->user->name ?? 'Pengguna tidak aktif' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-muted-foreground whitespace-nowrap">
                            {{ $item->boardingHouse->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="inline-flex items-center gap-0.5" aria-label="Rating {{ $item->rating }} dari 5">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="size-3.5 {{ $i <= $item->rating ? 'fill-current text-amber-500' : 'fill-current text-stone-200' }}" viewBox="0 0 20 20" aria-hidden="true">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                    </svg>
                                @endfor
                                <span class="ml-1.5 text-xs text-muted-foreground tabular-nums">{{ $item->rating }}/5</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-muted-foreground max-w-md">
                            <p class="line-clamp-2">{{ $item->content }}</p>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <form action="{{ route('testimonials.destroy', $item) }}" method="POST" data-confirm="Hapus ulasan ini?" data-confirm-title="Hapus ulasan" data-confirm-label="Ya, hapus" data-confirm-variant="destructive">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" variant="ghost" size="sm" class="text-destructive hover:text-destructive hover:bg-red-50">
                                    Hapus
                                </x-ui.button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-ui.table>
    @else
        <x-ui.empty
            title="Belum ada ulasan penghuni"
            description="Ulasan yang dikirimkan oleh penyewa setelah masa sewa disetujui akan muncul di sini."
        />
    @endif
@endsection
