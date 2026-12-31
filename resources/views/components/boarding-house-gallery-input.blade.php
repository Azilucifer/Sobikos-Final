@props([
    'existingImages' => collect(),
    'areaLabels' => [],
    'maxPhotos' => 10,
])

<div
    x-data="{
        max: {{ (int) $maxPhotos }},
        existingCount: {{ $existingImages->count() }},
        markedDelete: [],
        previews: [],
        limitWarning: '',
        get activeExistingCount() {
            return this.existingCount - this.markedDelete.length;
        },
        get remainingSlots() {
            return Math.max(0, this.max - this.activeExistingCount);
        },
        get totalCount() {
            return this.activeExistingCount + this.previews.length;
        },
        toggleDelete(id) {
            if (this.markedDelete.includes(id)) {
                this.markedDelete = this.markedDelete.filter(i => i !== id);
            } else {
                this.markedDelete.push(id);
            }
            this.limitWarning = '';
        },
        handleFiles(event) {
            const input = event.target;
            const selected = Array.from(input.files || []);
            this.limitWarning = '';

            if (selected.length > this.remainingSlots) {
                this.limitWarning = `Maksimal ${this.max} foto galeri per kos. Hanya ${this.remainingSlots} foto pertama yang diambil.`;
            }

            const allowed = selected.slice(0, this.remainingSlots);
            const dt = new DataTransfer();
            allowed.forEach(f => dt.items.add(f));
            input.files = dt.files;

            this.previews.forEach(p => URL.revokeObjectURL(p.url));
            this.previews = allowed.map((file, idx) => ({
                name: file.name,
                url: URL.createObjectURL(file),
                label: @js($areaLabels[0] ?? 'Tampak Luar'),
            }));
        },
        removeNew(idx) {
            const input = this.$refs.fileInput;
            const files = Array.from(input.files || []).filter((_, i) => i !== idx);
            const dt = new DataTransfer();
            files.forEach(f => dt.items.add(f));
            input.files = dt.files;

            if (this.previews[idx]) {
                URL.revokeObjectURL(this.previews[idx].url);
            }
            this.previews.splice(idx, 1);
            this.limitWarning = '';
        }
    }"
    class="flex flex-col gap-4 rounded-xl border border-border bg-secondary/25 p-4"
>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <p class="text-sm font-medium text-foreground">Galeri foto area kos (opsional)</p>
            <p class="text-xs text-muted-foreground mt-0.5">Tambahkan foto tampak luar, area parkir, kamar mandi, dapur, koridor, dan lainnya agar penyewa tahu kondisi asli kos.</p>
        </div>
        <span class="inline-flex items-center rounded-full border border-border bg-card px-2.5 py-0.5 text-xs font-medium text-foreground tabular-nums">
            <span x-text="totalCount"></span>&nbsp;/&nbsp;{{ $maxPhotos }} foto
        </span>
    </div>

    {{-- Foto galeri yang sudah tersimpan (mode edit) --}}
    @if($existingImages->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @foreach($existingImages as $img)
                <div
                    :class="markedDelete.includes({{ $img->id }}) ? 'opacity-50 border-destructive/50 bg-red-50/40' : 'border-border bg-card'"
                    class="rounded-lg border p-2.5 flex items-center gap-3 transition-opacity"
                >
                    <img src="{{ Storage::url($img->image) }}" alt="{{ $img->label ?? 'Foto kos' }}" class="size-16 rounded-md object-cover border border-border shrink-0 bg-muted">
                    <div class="min-w-0 flex-1 flex flex-col gap-1.5">
                        <select
                            name="existing_gallery_labels[{{ $img->id }}]"
                            :disabled="markedDelete.includes({{ $img->id }})"
                            class="h-8 w-full rounded-md border border-input bg-card px-2 text-xs text-foreground focus:outline-none focus:ring-2 focus:ring-ring"
                        >
                            @foreach($areaLabels as $preset)
                                <option value="{{ $preset }}" {{ ($img->label ?? '') === $preset ? 'selected' : '' }}>{{ $preset }}</option>
                            @endforeach
                            @if($img->label && !in_array($img->label, $areaLabels, true))
                                <option value="{{ $img->label }}" selected>{{ $img->label }}</option>
                            @endif
                        </select>
                        <div class="flex items-center justify-between gap-2">
                            <button
                                type="button"
                                @click="toggleDelete({{ $img->id }})"
                                class="text-xs font-medium cursor-pointer"
                                :class="markedDelete.includes({{ $img->id }}) ? 'text-primary hover:underline' : 'text-destructive hover:underline'"
                                x-text="markedDelete.includes({{ $img->id }}) ? 'Batalkan hapus' : 'Hapus foto'"
                            ></button>
                        </div>
                        <template x-if="markedDelete.includes({{ $img->id }})">
                            <input type="hidden" name="delete_gallery_ids[]" value="{{ $img->id }}">
                        </template>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Input unggah foto baru --}}
    <div>
        <input
            x-ref="fileInput"
            type="file"
            name="gallery_images[]"
            accept="image/*"
            multiple
            :disabled="remainingSlots === 0"
            @change="handleFiles($event)"
            class="block w-full text-sm text-muted-foreground file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-card file:text-foreground hover:file:bg-stone-200 border border-input rounded-lg p-1.5 bg-card cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
        >
        <p class="mt-1 text-xs text-muted-foreground" x-show="remainingSlots > 0">
            Pilih sekaligus beberapa foto (sisa kuota <span class="font-medium text-foreground" x-text="remainingSlots"></span> foto, maks. 10 MB per foto).
        </p>
        <p class="mt-1 text-xs text-amber-700 font-medium" x-show="remainingSlots === 0" x-cloak>
            Kuota 10 foto galeri sudah penuh. Hapus salah satu foto lama untuk mengunggah foto baru.
        </p>
        <p class="mt-1 text-xs text-destructive font-medium" x-show="limitWarning" x-text="limitWarning" x-cloak></p>
        @error('gallery_images')
            <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
        @enderror
        @error('gallery_images.*')
            <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
        @enderror
    </div>

    {{-- Preview foto baru beserta pilihan label area --}}
    <div x-show="previews.length > 0" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <template x-for="(item, idx) in previews" :key="item.url">
            <div class="rounded-lg border border-border bg-card p-2.5 flex items-center gap-3">
                <img :src="item.url" :alt="item.name" class="size-16 rounded-md object-cover border border-border shrink-0 bg-muted">
                <div class="min-w-0 flex-1 flex flex-col gap-1.5">
                    <p class="text-xs font-medium text-foreground truncate" x-text="item.name"></p>
                    <select
                        name="gallery_labels[]"
                        x-model="item.label"
                        class="h-8 w-full rounded-md border border-input bg-card px-2 text-xs text-foreground focus:outline-none focus:ring-2 focus:ring-ring"
                    >
                        @foreach($areaLabels as $preset)
                            <option value="{{ $preset }}">{{ $preset }}</option>
                        @endforeach
                    </select>
                    <button
                        type="button"
                        @click="removeNew(idx)"
                        class="self-start text-xs font-medium text-destructive hover:underline cursor-pointer"
                    >
                        Hapus pilihan
                    </button>
                </div>
            </div>
        </template>
    </div>
</div>
