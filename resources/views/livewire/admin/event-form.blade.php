<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.events.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-slate-900">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Acara
        </a>
    </div>

    <div class="grid gap-6 xl:grid-cols-12">
        <!-- Form Kolom Kiri -->
        <form wire:submit="save" class="space-y-6 xl:col-span-7">
            <div class="rounded-2xl border border-[#E2E8F0] bg-white p-6">
                <h2 class="text-base font-bold text-slate-900">Informasi Utama Acara</h2>
                <p class="mt-0.5 text-xs text-slate-500">Detail ini akan ditampilkan di halaman sambutan tamu saat memindai QR Code.</p>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Nama Pengantin / Tuan Rumah</label>
                        <input
                            type="text"
                            wire:model.live.debounce.250ms="couple_names"
                            placeholder="Contoh: Budi & Ani"
                            class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-slate-900"
                        >
                        @error('couple_names') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Nama Acara</label>
                        <input
                            type="text"
                            wire:model.live.debounce.250ms="name"
                            placeholder="Contoh: Resepsi Pernikahan"
                            class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-slate-900"
                        >
                        @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal Acara</label>
                        <input
                            type="date"
                            wire:model.live="event_date"
                            class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-slate-900"
                        >
                        @error('event_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Slug URL Acara</label>
                        <div class="flex rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] focus-within:border-slate-900 focus-within:bg-white">
                            <span class="flex items-center px-3 text-xs font-medium text-slate-500">/e/</span>
                            <input
                                type="text"
                                wire:model.live.debounce.250ms="slug"
                                placeholder="budi-dan-ani"
                                class="w-full rounded-r-xl bg-transparent py-2.5 pr-3.5 text-sm text-slate-900 outline-none"
                            >
                        </div>
                        @error('slug') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Pesan Sambutan Tamu</label>
                        <textarea
                            rows="3"
                            wire:model.live.debounce.250ms="welcome_message"
                            placeholder="Tulis pesan hangat untuk tamu undangan..."
                            class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-slate-900"
                        ></textarea>
                        @error('welcome_message') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Upload & Crop/Resize Foto Pengantin -->
            <div class="rounded-2xl border border-[#E2E8F0] bg-white p-6">
                <h2 class="text-base font-bold text-slate-900">Foto Pengantin / Cover Acara</h2>
                <p class="mt-0.5 text-xs text-slate-500">Foto otomatis di-crop dan di-resize menjadi 1000×1000 px saat disimpan.</p>

                <div class="mt-4 space-y-4">
                    <input
                        type="file"
                        wire:model="coverPhoto"
                        accept="image/png,image/jpeg,image/webp"
                        class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-slate-800"
                    >
                    @error('coverPhoto') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror

                    <div wire:loading wire:target="coverPhoto" class="text-xs font-medium text-slate-500">
                        Mengunggah pratinjau foto...
                    </div>

                    @if ($coverPhoto)
                        <div class="grid gap-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-4 sm:grid-cols-2">
                            <div class="flex flex-col items-center">
                                <div class="h-44 w-44 overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white">
                                    <img
                                        src="{{ $coverPhoto->temporaryUrl() }}"
                                        alt="Preview Crop"
                                        class="h-full w-full object-cover"
                                        style="object-position: {{ round($cropX * 100) }}% {{ round($cropY * 100) }}%; transform: scale({{ round(1 / max(0.5, $cropSize), 2) }}); transform-origin: {{ round($cropX * 100) }}% {{ round($cropY * 100) }}%;"
                                    >
                                </div>
                                <span class="mt-2 text-[11px] text-slate-500">Pratinjau area crop</span>
                            </div>

                            <div class="space-y-3">
                                <div>
                                    <label class="flex justify-between text-xs font-medium text-slate-700">
                                        <span>Fokus Horizontal</span>
                                        <span>{{ round($cropX * 100) }}%</span>
                                    </label>
                                    <input type="range" min="0" max="0.5" step="0.05" wire:model.live="cropX" class="mt-1 w-full accent-slate-900">
                                </div>
                                <div>
                                    <label class="flex justify-between text-xs font-medium text-slate-700">
                                        <span>Fokus Vertikal</span>
                                        <span>{{ round($cropY * 100) }}%</span>
                                    </label>
                                    <input type="range" min="0" max="0.5" step="0.05" wire:model.live="cropY" class="mt-1 w-full accent-slate-900">
                                </div>
                                <div>
                                    <label class="flex justify-between text-xs font-medium text-slate-700">
                                        <span>Area Crop</span>
                                        <span>{{ round($cropSize * 100) }}%</span>
                                    </label>
                                    <input type="range" min="0.5" max="1" step="0.05" wire:model.live="cropSize" class="mt-1 w-full accent-slate-900">
                                </div>
                            </div>
                        </div>
                    @elseif ($event?->cover_photo_url)
                        <div class="flex items-center gap-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
                            <img src="{{ $event->cover_photo_url }}" alt="Cover saat ini" class="h-16 w-16 rounded-xl object-cover">
                            <p class="text-xs text-slate-600">Cover saat ini tersimpan. Unggah foto baru jika ingin mengganti.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Pengaturan Kamera & Theme -->
            <div class="rounded-2xl border border-[#E2E8F0] bg-white p-6">
                <h2 class="text-base font-bold text-slate-900">Pengaturan Kamera & Theme</h2>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">Maksimal Foto per Tamu</label>
                        <input
                            type="number"
                            min="1"
                            max="100"
                            wire:model.live="max_photos"
                            class="w-full rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-slate-900"
                        >
                        @error('max_photos') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col justify-center gap-3 pt-1">
                        <label class="flex items-center gap-2.5 text-sm font-medium text-slate-700">
                            <input type="checkbox" wire:model.live="enable_greeting_video" class="h-4 w-4 rounded border-slate-300 text-slate-900">
                            Aktifkan Video Ucapan di Awal
                        </label>
                        <label class="flex items-center gap-2.5 text-sm font-medium text-slate-700">
                            <input type="checkbox" wire:model.live="is_active" class="h-4 w-4 rounded border-slate-300 text-slate-900">
                            Acara Aktif (Bisa Diakses Tamu)
                        </label>
                    </div>
                </div>

                <div class="mt-5">
                    <label class="mb-2 block text-sm font-medium text-slate-700">Pilihan Theme Tampilan</label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($themes as $key => $item)
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-3.5 transition {{ $theme === $key ? 'border-slate-900 bg-slate-50 ring-1 ring-slate-900' : 'border-[#E2E8F0] bg-white hover:bg-slate-50' }}">
                                <input type="radio" wire:model.live="theme" value="{{ $key }}" class="mt-1 text-slate-900">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-semibold text-slate-900">{{ $item['label'] }}</span>
                                        <span class="flex items-center gap-1 rounded-full border border-slate-200 bg-white px-1.5 py-0.5">
                                            <span class="h-3 w-3 rounded-full border border-slate-200" style="background: {{ $item['bg_primary'] }}"></span>
                                            <span class="h-3 w-3 rounded-full border border-slate-200" style="background: {{ $item['surface'] }}"></span>
                                            <span class="h-3 w-3 rounded-full" style="background: {{ $item['accent_color'] }}"></span>
                                        </span>
                                    </div>
                                    <p class="mt-1 text-[11px] font-medium text-slate-400" style="font-family: {{ $item['font_heading'] }};">
                                        Aa • {{ $item['font_label'] }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $item['description'] }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('theme') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.events.index') }}" class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="rounded-xl bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800 disabled:opacity-60"
                >
                    <span wire:loading.remove wire:target="save">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Buat Acara & Akun Klien' }}
                    </span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </button>
            </div>
        </form>

        <!-- Live Preview Mini Kolom Kanan -->
        <div class="xl:col-span-5" x-data="{ previewMode: 'welcome' }">
            <div class="sticky top-6 rounded-2xl border border-[#E2E8F0] bg-white p-5">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Live Preview Halaman Tamu</h3>
                        <p class="text-xs text-slate-500">Theme: {{ $activeTheme['label'] }}</p>
                    </div>
                    <div class="flex rounded-xl bg-slate-100 p-1 text-[11px] font-semibold">
                        <button type="button" @click="previewMode = 'welcome'" :class="previewMode === 'welcome' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500'" class="rounded-lg px-2.5 py-1 transition">Sambutan</button>
                        <button type="button" @click="previewMode = 'camera'" :class="previewMode === 'camera' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500'" class="rounded-lg px-2.5 py-1 transition">Kamera</button>
                    </div>
                </div>

                <div class="mx-auto max-w-[330px] rounded-[2rem] border-[6px] border-slate-900 bg-slate-900 p-1 shadow-lg">
                    <div
                        data-snap-theme="{{ $theme }}"
                        class="snap-theme-root relative min-h-[530px] overflow-hidden rounded-[1.6rem]"
                    >
                        <template x-if="previewMode === 'welcome'">
                            <div class="relative p-5">
                                <x-guest.theme-ornament :theme-key="$theme" />

                                <div class="relative z-10 mb-4 text-center">
                                    <span class="snap-badge-accent inline-block rounded-full px-3 py-1 text-[10px] font-semibold uppercase tracking-widest">
                                        {{ $name ?: 'Nama Acara' }}
                                    </span>
                                </div>

                                <div class="snap-card relative z-10 p-5 text-center">
                                    <div class="mx-auto mb-4 h-36 w-36 overflow-hidden border-4 {{ $activeTheme['portrait_shape'] }}" style="border-color: var(--accent-soft);">
                                        @if ($coverPhoto)
                                            <img
                                                src="{{ $coverPhoto->temporaryUrl() }}"
                                                alt="Cover Preview"
                                                class="h-full w-full object-cover"
                                            >
                                        @elseif ($event?->cover_photo_url)
                                            <img
                                                src="{{ $event->cover_photo_url }}"
                                                alt="Cover Preview"
                                                class="h-full w-full object-cover"
                                            >
                                        @else
                                            <div class="snap-muted flex h-full w-full items-center justify-center text-xs" style="background-color: var(--bg-primary);">
                                                Foto Pengantin
                                            </div>
                                        @endif
                                    </div>

                                    <h4 class="snap-heading text-xl font-bold leading-snug">
                                        {{ $couple_names ?: 'Budi & Ani' }}
                                    </h4>

                                    <p class="snap-muted mt-1 text-xs">
                                        {{ $event_date ? \Carbon\Carbon::parse($event_date)->translatedFormat('d F Y') : 'Tanggal Acara' }}
                                    </p>

                                    <p class="snap-muted mt-3 text-xs leading-relaxed">
                                        {{ $welcome_message ?: 'Selamat datang di acara kami!' }}
                                    </p>

                                    <div class="mt-4 space-y-2.5 text-left">
                                        <div class="snap-input snap-muted rounded-xl px-3 py-2 text-xs opacity-80">
                                            Tulis nama Anda...
                                        </div>
                                        <div class="snap-btn-accent rounded-xl py-2.5 text-center text-xs font-semibold">
                                            {{ $enable_greeting_video ? 'Mulai & Rekam Ucapan' : 'Buka Kamera Acara' }}
                                        </div>
                                    </div>

                                    <p class="snap-muted mt-3 text-[11px]">
                                        Kuota: {{ $max_photos ?: 10 }} Foto • {{ $enable_greeting_video ? 'Video Ucapan Aktif' : 'Tanpa Video' }}
                                    </p>
                                </div>
                            </div>
                        </template>

                        <template x-if="previewMode === 'camera'">
                            <div class="relative min-h-[530px] p-4">
                                <x-guest.theme-ornament :theme-key="$theme" />
                                <div class="snap-card relative z-10 flex flex-col justify-between p-4">
                                    <div>
                                        <div class="flex items-center justify-between gap-2">
                                            <div>
                                                <p class="snap-muted text-[9px] font-semibold uppercase tracking-wider">Kamera Sekali Pakai</p>
                                                <p class="snap-heading text-xs font-bold">Kuota {{ $max_photos ?: 10 }} Foto / Orang</p>
                                            </div>
                                            <span class="snap-badge-accent rounded-full px-2.5 py-1 text-[10px] font-bold">
                                                Sisa {{ $max_photos ?: 10 }} / {{ $max_photos ?: 10 }}
                                            </span>
                                        </div>
                                        <div class="mt-2.5 grid grid-cols-10 gap-1">
                                            @for ($i = 0; $i < 10; $i++)
                                                <span class="h-1.5 rounded-full" style="background-color: {{ $i < 3 ? 'var(--accent-color)' : 'rgba(148,163,184,0.35)' }};"></span>
                                            @endfor
                                        </div>
                                    </div>

                                    <div class="relative my-3 flex aspect-[3/4] items-center justify-center overflow-hidden rounded-2xl bg-slate-900 p-5 text-center text-white">
                                        <span class="absolute left-2.5 top-2.5 rounded-full bg-black/45 px-2 py-0.5 font-mono text-[9px] font-bold text-amber-300">EXP 04/{{ str_pad((string) ($max_photos ?: 10), 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="absolute right-2.5 top-2.5 rounded-full bg-black/45 px-2 py-0.5 text-[9px] font-semibold text-white">↻ Belakang</span>
                                        <p class="text-[11px] text-slate-300">Viewfinder Kamera Tamu</p>
                                    </div>

                                    <div class="grid grid-cols-3 items-center pt-1 text-center">
                                        <span class="mx-auto flex h-9 w-9 items-center justify-center rounded-xl border text-[9px] font-semibold" style="border-color: var(--card-border);">Foto</span>
                                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full border-4 p-1" style="border-color: var(--accent-color);">
                                            <span class="snap-btn-accent block h-full w-full rounded-full"></span>
                                        </span>
                                        <span class="mx-auto flex h-9 w-9 items-center justify-center rounded-xl border text-[9px] font-semibold" style="border-color: var(--card-border);">Flip</span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
