<div wire:poll.5s class="space-y-6">
    @if (session('status'))
        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">
            {{ session('status') }}
        </div>
    @endif

    <!-- Header Ringkasan & Aksi Cepat -->
    <div x-data="{ copiedLink: false }" class="rounded-2xl border border-[#E2E8F0] bg-white p-6">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-4">
                @if ($event->cover_photo_url)
                    <img
                        src="{{ $event->cover_photo_url }}"
                        alt="{{ $event->couple_names }}"
                        class="h-16 w-16 shrink-0 rounded-2xl border border-[#E2E8F0] object-cover sm:h-20 sm:w-20"
                    >
                @else
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-[#E2E8F0] bg-slate-100 text-base font-bold text-slate-500 sm:h-20 sm:w-20">
                        {{ strtoupper(substr($event->couple_names, 0, 2)) }}
                    </div>
                @endif

                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $event->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $event->is_active ? 'bg-emerald-600' : 'bg-slate-400' }}"></span>
                            {{ $event->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-600">
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"></span>
                            Pembaruan Otomatis (5d)
                        </span>
                    </div>
                    <h2 class="mt-1.5 text-xl font-bold text-slate-900">{{ $event->couple_names }}</h2>
                    <p class="text-sm text-slate-500">
                        {{ $event->name }} • {{ $event->event_date?->translatedFormat('d F Y') }} • {{ $themes[$event->theme]['label'] ?? $event->theme }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    @click="navigator.clipboard.writeText('{{ $event->guest_url }}'); copiedLink = true; setTimeout(() => copiedLink = false, 2000)"
                    class="rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                    x-text="copiedLink ? 'Link Tersalin!' : 'Salin Link Acara'"
                ></button>

                <button
                    type="button"
                    wire:click="toggleQrModal"
                    class="rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    QR Code
                </button>

                <a
                    href="{{ route('panel.events.poster', $event) }}"
                    target="_blank"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Poster Siap Cetak
                </a>

                <a
                    href="{{ route('panel.events.export-zip', $event) }}"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-800"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Unduh Semua Media (ZIP)
                </a>
            </div>
        </div>
    </div>

    <!-- Kartu Statistik -->
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Total Tamu Aktif</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['guests_count'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Total Video Ucapan</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['videos_count'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Total Foto Terkumpul</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">
                {{ $stats['photos_count'] }}
                @if ($stats['hidden_count'] > 0)
                    <span class="ml-1 text-xs font-normal text-slate-400">({{ $stats['hidden_count'] }} disembunyikan)</span>
                @endif
            </p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Status Acara</p>
            <p class="mt-2 text-2xl font-bold {{ $event->is_active ? 'text-emerald-600' : 'text-slate-500' }}">
                {{ $event->is_active ? 'Aktif' : 'Nonaktif' }}
            </p>
        </div>
    </div>

    <!-- Tab Navigasi & Pencarian Tamu -->
    <div class="flex flex-col gap-3 rounded-2xl border border-[#E2E8F0] bg-white p-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap gap-1.5 rounded-xl bg-[#F8FAFC] p-1">
            <button
                type="button"
                wire:click="setTab('photos')"
                class="rounded-lg px-3.5 py-2 text-xs font-semibold transition {{ $activeTab === 'photos' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900' }}"
            >
                Galeri Foto ({{ $photos->count() }})
            </button>
            <button
                type="button"
                wire:click="setTab('videos')"
                class="rounded-lg px-3.5 py-2 text-xs font-semibold transition {{ $activeTab === 'videos' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900' }}"
            >
                Video Ucapan ({{ $videos->count() }})
            </button>
            <button
                type="button"
                wire:click="setTab('guests')"
                class="rounded-lg px-3.5 py-2 text-xs font-semibold transition {{ $activeTab === 'guests' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900' }}"
            >
                Daftar Tamu ({{ $guests->count() }})
            </button>
        </div>

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <input
                type="text"
                wire:model.live.debounce.300ms="guestSearch"
                placeholder="Cari nama tamu..."
                class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-sm text-slate-900 outline-none focus:border-slate-900 focus:bg-white sm:w-56"
            >

            @if ($activeTab !== 'guests')
                <select
                    wire:model.live="moderationFilter"
                    class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-sm text-slate-700 outline-none focus:border-slate-900"
                >
                    <option value="all">Semua Media</option>
                    <option value="visible">Hanya Tampil</option>
                    <option value="hidden">Disembunyikan</option>
                </select>
            @endif
        </div>
    </div>

    <!-- Konten Tab -->
    @if ($activeTab === 'photos')
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5">
            @if ($photos->isEmpty())
                <div class="py-12 text-center">
                    <p class="text-sm font-semibold text-slate-800">Belum ada foto tamu</p>
                    <p class="mt-1 text-xs text-slate-500">Foto yang diunggah tamu akan otomatis tampil di sini secara realtime.</p>
                </div>
            @else
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($photos as $photo)
                        <div
                            wire:key="recap-photo-{{ $photo->id }}"
                            class="group overflow-hidden rounded-xl border border-[#E2E8F0] bg-white transition {{ $photo->is_hidden ? 'opacity-60' : '' }}"
                        >
                            <div class="relative aspect-square overflow-hidden bg-slate-100">
                                <button
                                    type="button"
                                    wire:click="openLightbox({{ $photo->id }})"
                                    class="block h-full w-full"
                                >
                                    <img
                                        src="{{ route('panel.media.thumb', ['event' => $event->id, 'mediaItem' => $photo->id]) }}"
                                        alt="Foto oleh {{ $photo->guestSession?->guest_name ?? 'Tamu' }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                    >
                                </button>
                                @if ($photo->is_hidden)
                                    <span class="absolute left-2 top-2 rounded-full bg-slate-900/80 px-2.5 py-0.5 text-[10px] font-semibold text-white">
                                        Disembunyikan
                                    </span>
                                @endif
                            </div>

                            <div class="space-y-2 p-3">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="truncate text-xs font-semibold text-slate-900">
                                        {{ $photo->guestSession?->guest_name ?? 'Tamu' }}
                                    </p>
                                    <span class="shrink-0 text-[11px] text-slate-400">
                                        {{ $photo->created_at?->format('H:i') }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-1.5">
                                    <button
                                        type="button"
                                        wire:click="toggleHide({{ $photo->id }})"
                                        class="flex-1 rounded-lg border px-2 py-1 text-[11px] font-semibold transition {{ $photo->is_hidden ? 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'border-[#E2E8F0] bg-white text-slate-700 hover:bg-slate-50' }}"
                                    >
                                        {{ $photo->is_hidden ? 'Tampilkan' : 'Sembunyikan' }}
                                    </button>
                                    <a
                                        href="{{ route('panel.media.download', ['event' => $event->id, 'mediaItem' => $photo->id]) }}"
                                        class="rounded-lg bg-slate-900 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-slate-800"
                                    >
                                        Unduh
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @elseif ($activeTab === 'videos')
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5">
            @if ($videos->isEmpty())
                <div class="py-12 text-center">
                    <p class="text-sm font-semibold text-slate-800">Belum ada video ucapan</p>
                    <p class="mt-1 text-xs text-slate-500">Video ucapan yang dikirim tamu akan muncul otomatis di sini.</p>
                </div>
            @else
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($videos as $video)
                        <div
                            wire:key="recap-video-{{ $video->id }}"
                            class="overflow-hidden rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-3 {{ $video->is_hidden ? 'opacity-60' : '' }}"
                        >
                            <div wire:ignore class="overflow-hidden rounded-xl bg-black">
                                <video
                                    src="{{ route('panel.media.view', ['event' => $event->id, 'mediaItem' => $video->id]) }}"
                                    controls
                                    playsinline
                                    preload="metadata"
                                    class="aspect-[4/3] w-full object-contain"
                                ></video>
                            </div>

                            <div class="mt-3 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900">
                                        {{ $video->guestSession?->guest_name ?? 'Tamu' }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        {{ $video->created_at?->translatedFormat('d M Y, H:i') }}
                                        @if ($video->is_hidden)
                                            • <span class="font-semibold text-amber-700">Disembunyikan</span>
                                        @endif
                                    </p>
                                </div>

                                <div class="flex shrink-0 items-center gap-1.5">
                                    <button
                                        type="button"
                                        wire:click="toggleHide({{ $video->id }})"
                                        class="rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100"
                                    >
                                        {{ $video->is_hidden ? 'Tampilkan' : 'Sembunyikan' }}
                                    </button>
                                    <a
                                        href="{{ route('panel.media.download', ['event' => $event->id, 'mediaItem' => $video->id]) }}"
                                        class="rounded-lg bg-slate-900 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-slate-800"
                                    >
                                        Unduh
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @else
        <!-- Daftar Tamu -->
        <div class="overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white">
            @if ($guests->isEmpty())
                <div class="px-6 py-12 text-center">
                    <p class="text-sm font-semibold text-slate-800">Belum ada tamu terdaftar</p>
                    <p class="mt-1 text-xs text-slate-500">Daftar tamu akan terisi saat tamu memindai QR Code dan memasukkan nama.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E2E8F0] text-left text-sm">
                        <thead class="bg-[#F8FAFC] text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Nama Tamu</th>
                                <th class="px-4 py-3.5">Video Ucapan</th>
                                <th class="px-4 py-3.5">Foto Diambil</th>
                                <th class="px-5 py-3.5">Waktu Masuk</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0]">
                            @foreach ($guests as $guest)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $guest->guest_name }}</td>
                                    <td class="px-4 py-3.5">
                                        @if ($guest->has_recorded_video)
                                            <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">Sudah Rekam</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-500">Belum</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-slate-700">
                                        <span class="font-semibold">{{ $guest->photos_taken }}</span> / {{ $event->max_photos }}
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-slate-500">
                                        {{ $guest->created_at?->translatedFormat('d M Y, H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif

    <!-- Lightbox Galeri Foto -->
    @if ($lightboxMedia)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/90 p-4" wire:click.self="closeLightbox">
            <div class="w-full max-w-3xl space-y-4">
                <div class="flex items-center justify-between text-white">
                    <div>
                        <p class="text-sm font-bold">{{ $lightboxMedia->guestSession?->guest_name ?? 'Tamu' }}</p>
                        <p class="text-xs text-slate-300">{{ $lightboxMedia->created_at?->translatedFormat('d M Y, H:i') }}</p>
                    </div>
                    <button wire:click="closeLightbox" class="rounded-lg bg-white/10 p-2 text-white hover:bg-white/20">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="relative flex items-center justify-center overflow-hidden rounded-2xl bg-black">
                    <img
                        src="{{ route('panel.media.view', ['event' => $event->id, 'mediaItem' => $lightboxMedia->id]) }}"
                        alt="Foto oleh {{ $lightboxMedia->guestSession?->guest_name ?? 'Tamu' }}"
                        class="max-h-[70vh] w-auto object-contain"
                    >
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <button type="button" wire:click="stepLightbox(-1)" class="rounded-xl bg-white/15 px-3.5 py-2 text-xs font-semibold text-white hover:bg-white/25">
                            ← Sebelumnya
                        </button>
                        <button type="button" wire:click="stepLightbox(1)" class="rounded-xl bg-white/15 px-3.5 py-2 text-xs font-semibold text-white hover:bg-white/25">
                            Berikutnya →
                        </button>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            wire:click="toggleHide({{ $lightboxMedia->id }})"
                            class="rounded-xl bg-white/15 px-4 py-2 text-xs font-semibold text-white hover:bg-white/25"
                        >
                            {{ $lightboxMedia->is_hidden ? 'Tampilkan Kembali' : 'Sembunyikan Foto' }}
                        </button>
                        <a
                            href="{{ route('panel.media.download', ['event' => $event->id, 'mediaItem' => $lightboxMedia->id]) }}"
                            class="rounded-xl bg-white px-4 py-2 text-xs font-semibold text-slate-900 hover:bg-slate-100"
                        >
                            Unduh Foto
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal QR Code -->
    @if ($showQrModal && $qrSvg)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div x-data="{ copiedUrl: false }" class="w-full max-w-md rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-xl">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">QR Code Acara</h3>
                        <p class="text-xs text-slate-500">{{ $event->couple_names }} — {{ $event->name }}</p>
                    </div>
                    <button wire:click="toggleQrModal" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="mt-4 flex justify-center rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-5">
                    <div class="rounded-xl bg-white p-3 shadow-xs">
                        {!! $qrSvg !!}
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3">
                    <a href="{{ route('events.qr.svg', $event) }}" class="rounded-xl border border-[#E2E8F0] bg-white px-4 py-2.5 text-center text-sm font-semibold text-slate-800 hover:bg-slate-50">
                        Unduh SVG
                    </a>
                    <a href="{{ route('events.qr.png', $event) }}" class="rounded-xl bg-slate-900 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-slate-800">
                        Unduh PNG
                    </a>
                </div>

                <a
                    href="{{ route('panel.events.poster', $event) }}"
                    target="_blank"
                    class="mt-3 block w-full rounded-xl border border-slate-900 bg-slate-50 px-4 py-2.5 text-center text-sm font-semibold text-slate-900 hover:bg-slate-100"
                >
                    Buka Poster Siap Cetak (A4 / A5 / A3)
                </a>
            </div>
        </div>
    @endif
</div>
