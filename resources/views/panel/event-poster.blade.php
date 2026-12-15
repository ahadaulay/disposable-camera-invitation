<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poster QR — {{ $event->couple_names }} | SnapMomen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body
    x-data="snapmomenPosterExporter({
        slug: @js($event->slug),
        eventName: @js($event->name),
        coupleNames: @js($event->couple_names),
        eventDate: @js($event->event_date?->translatedFormat('d F Y') ?? ''),
        coverUrl: @js($event->cover_photo_url),
        qrPngDataUri: @js($qrPngDataUri),
        shortUrl: @js(preg_replace('#^https?://#', '', $event->guest_url)),
        maxPhotos: {{ (int) $event->max_photos }},
        enableVideo: @js((bool) $event->enable_greeting_video),
        themeKey: @js($event->theme),
        theme: @js($theme),
        size: @js($size)
    })"
    class="min-h-screen bg-slate-100 text-slate-900 antialiased"
>
    <!-- Toolbar Kontrol Cetak (Disembunyikan otomatis saat Print) -->
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur-md print:hidden">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <div class="flex items-center gap-3">
                <a
                    href="{{ auth()->user()?->isAdmin() ? route('admin.events.recap', $event) : route('client.dashboard') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Kembali
                </a>
                <div>
                    <p class="text-sm font-bold text-slate-900">Poster QR Siap Pajang</p>
                    <p class="text-xs text-slate-500">{{ $event->couple_names }} • Theme {{ $theme['label'] }}</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="flex rounded-xl bg-slate-100 p-1 text-xs font-semibold">
                    <button type="button" @click="paperSize = 'a5'" :class="paperSize === 'a5' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500'" class="rounded-lg px-2.5 py-1.5">A5 (Meja)</button>
                    <button type="button" @click="paperSize = 'a4'" :class="paperSize === 'a4' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500'" class="rounded-lg px-2.5 py-1.5">A4 (Standar)</button>
                    <button type="button" @click="paperSize = 'a3'" :class="paperSize === 'a3' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500'" class="rounded-lg px-2.5 py-1.5">A3 (Standing)</button>
                </div>

                <button
                    type="button"
                    @click="downloadPng()"
                    :disabled="exporting"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-800 hover:bg-slate-50 disabled:opacity-60"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span x-text="exporting ? 'Menyiapkan PNG...' : 'Unduh PNG (A4)'"></span>
                </button>

                <button
                    type="button"
                    @click="printPoster()"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print / Simpan PDF
                </button>
            </div>
        </div>

        <!-- Kustomisasi Cepat Teks Ajakan -->
        <div class="border-t border-slate-100 bg-slate-50/80">
            <div class="mx-auto grid max-w-5xl gap-3 px-4 py-2.5 sm:grid-cols-2">
                <label class="flex items-center gap-2 text-xs text-slate-600">
                    <span class="shrink-0 font-semibold">Judul Ajakan:</span>
                    <input type="text" x-model="headline" class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs text-slate-800 outline-none focus:border-slate-900">
                </label>
                <label class="flex items-center gap-2 text-xs text-slate-600">
                    <span class="shrink-0 font-semibold">Instruksi:</span>
                    <input type="text" x-model="subtext" class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs text-slate-800 outline-none focus:border-slate-900">
                </label>
            </div>
        </div>
    </header>

    <!-- Area Preview & Cetak Poster -->
    <main class="flex flex-col items-center justify-center px-4 py-8 print:block print:p-0">
        <div
            data-snap-theme="{{ $event->theme }}"
            :class="{
                'max-w-[520px]': paperSize === 'a5',
                'max-w-[740px]': paperSize === 'a4',
                'max-w-[920px]': paperSize === 'a3'
            }"
            class="poster-sheet snap-theme-root relative aspect-[210/297] w-full overflow-hidden rounded-3xl p-7 shadow-2xl transition-all duration-300 sm:p-10 print:rounded-none print:p-10 print:shadow-none"
        >
            <x-guest.theme-ornament :theme-key="$event->theme" />

            <!-- Bingkai Kartu Poster Utama -->
            <div class="snap-card relative z-10 flex h-full w-full flex-col items-center justify-between px-6 py-8 text-center sm:px-10 sm:py-10">
                <!-- Garis bingkai dalam halus -->
                <div class="pointer-events-none absolute inset-3 rounded-[inherit] border" style="border-color: var(--accent-soft);"></div>

                <!-- Bagian Atas: Nama Acara, Foto & Nama Pengantin -->
                <div class="relative z-10 flex flex-col items-center">
                    <span class="snap-badge-accent inline-block rounded-full px-4 py-1.5 text-[11px] font-semibold uppercase tracking-[0.2em] sm:text-xs">
                        {{ $event->name }}
                    </span>

                    @if ($event->cover_photo_url)
                        <div class="mt-5 h-32 w-32 overflow-hidden border-4 sm:h-40 sm:w-40 {{ $theme['portrait_shape'] ?? 'rounded-full' }}" style="border-color: var(--accent-soft);">
                            <img
                                src="{{ $event->cover_photo_url }}"
                                alt="{{ $event->couple_names }}"
                                class="h-full w-full object-cover"
                            >
                        </div>
                    @endif

                    <h1 class="snap-heading mt-4 text-3xl font-bold leading-tight sm:text-5xl">
                        {{ $event->couple_names }}
                    </h1>

                    @if ($event->event_date)
                        <p class="snap-muted mt-2 text-xs font-medium tracking-wide sm:text-sm">
                            {{ $event->event_date->translatedFormat('d F Y') }}
                        </p>
                    @endif
                </div>

                <!-- Pemisah Dekoratif -->
                <div class="relative z-10 my-3 flex w-full max-w-xs items-center gap-3">
                    <span class="h-px flex-1" style="background-color: var(--card-border);"></span>
                    <span class="h-2 w-2 rotate-45" style="background-color: var(--accent-color);"></span>
                    <span class="h-px flex-1" style="background-color: var(--card-border);"></span>
                </div>

                <!-- Bagian Tengah: Ajakan & QR Code -->
                <div class="relative z-10 flex flex-col items-center">
                    <h2 class="snap-heading text-lg font-bold sm:text-2xl" x-text="headline"></h2>
                    <p class="snap-muted mt-1.5 max-w-md text-xs leading-relaxed sm:text-sm" x-text="subtext"></p>

                    <div
                        class="mt-5 rounded-3xl border-2 bg-white p-4 shadow-md sm:p-5"
                        style="border-color: var(--accent-color);"
                    >
                        <div class="h-44 w-44 sm:h-56 sm:w-56 [&>svg]:h-full [&>svg]:w-full">
                            {!! $qrSvg !!}
                        </div>
                    </div>
                </div>

                <!-- Bagian Bawah: Info Kuota & URL -->
                <div class="relative z-10 mt-4 space-y-1.5">
                    <p class="text-xs font-semibold sm:text-sm" style="color: var(--accent-color);">
                        Kuota {{ $event->max_photos }} Foto / Tamu
                        @if ($event->enable_greeting_video)
                            • Video Ucapan
                        @endif
                        • Tanpa Instal Aplikasi
                    </p>
                    <p class="snap-muted text-[11px] font-medium tracking-wide sm:text-xs">
                        {{ preg_replace('#^https?://#', '', $event->guest_url) }}
                    </p>
                </div>
            </div>
        </div>

        <p class="mt-4 text-center text-xs text-slate-500 print:hidden">
            Tip cetak: Saat menekan <strong>Print / Simpan PDF</strong>, aktifkan opsi <em>Background graphics</em> di dialog printer agar warna &amp; ornamen tema tercetak penuh.
        </p>
    </main>

    @livewireScripts
</body>
</html>
