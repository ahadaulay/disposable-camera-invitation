<div
    data-snap-theme="{{ $event->theme }}"
    x-data="{
        eventId: {{ $event->id }},
        storageKey: 'snapmomen_device_{{ $event->id }}',
        skipKey: 'snapmomen_skip_video_{{ $event->id }}',
        init() {
            const savedToken = localStorage.getItem(this.storageKey);
            const skipped = localStorage.getItem(this.skipKey) === '1';
            if (savedToken && (!@js((bool) $guestSession) || (skipped && @js($stage === 'video')))) {
                this.$wire.syncDeviceToken(savedToken, skipped);
            } else if (@js((bool) $deviceToken)) {
                localStorage.setItem(this.storageKey, @js($deviceToken));
            }
        }
    }"
    @snapmomen-store-token.window="localStorage.setItem('snapmomen_device_' + $event.detail.eventId, $event.detail.token)"
    @snapmomen-video-skipped.window="localStorage.setItem('snapmomen_skip_video_' + $event.detail.eventId, '1')"
    class="snap-theme-root relative min-h-screen antialiased"
>
    <!-- Definisi Filter Warna SVG untuk Live Preview Efek Bibir & Wajah -->
    <svg class="pointer-events-none absolute h-0 w-0 overflow-hidden" aria-hidden="true">
        <defs>
            <filter id="snap-fx-rosy-lips" color-interpolation-filters="sRGB">
                <feColorMatrix type="matrix" values="
                    1.08  -0.04  -0.02  0  0.01
                   -0.02   1.01   0.01  0  0.01
                    0.02  -0.01   1.02  0  0.01
                    0      0      0     1  0" />
            </filter>
            <filter id="snap-fx-peach-lip" color-interpolation-filters="sRGB">
                <feColorMatrix type="matrix" values="
                    1.09  -0.03  -0.03  0  0.02
                    0.01   1.01  -0.01  0  0.01
                   -0.02   0.00   0.96  0  0.00
                    0      0      0     1  0" />
            </filter>
            <filter id="snap-fx-korean-glow" color-interpolation-filters="sRGB">
                <feColorMatrix type="matrix" values="
                    1.05  -0.02   0.01  0  0.02
                   -0.01   1.02   0.01  0  0.01
                    0.02   0.00   1.06  0  0.02
                    0      0      0     1  0" />
            </filter>
        </defs>
    </svg>

    @if (! $event->is_active)
        <div class="relative flex min-h-screen items-center justify-center px-4 py-10">
            <x-guest.theme-ornament :theme-key="$event->theme" />
            <div class="snap-card snap-fade-up relative z-10 w-full max-w-md p-8 text-center">
                <h1 class="snap-heading text-xl font-bold">Acara Tidak Aktif</h1>
                <p class="snap-muted mt-2 text-sm">
                    Halaman dokumentasi untuk acara ini sedang dinonaktifkan oleh penyelenggara.
                </p>
            </div>
        </div>
    @elseif ($stage === 'welcome')
        <!-- Tahap 0: Halaman Sambutan & Input Nama 1x -->
        <div class="relative flex min-h-screen items-center justify-center px-4 py-8">
            <x-guest.theme-ornament :theme-key="$event->theme" />

            <div class="snap-fade-up relative z-10 w-full max-w-md text-center">
                <span class="snap-badge-accent mb-4 inline-block rounded-full px-3.5 py-1 text-xs font-semibold uppercase tracking-widest">
                    {{ $event->name }}
                </span>

                <div class="snap-card p-6 sm:p-8">
                    @if ($event->cover_photo_url)
                        <div class="mx-auto mb-5 h-40 w-40 overflow-hidden border-4 {{ $theme['portrait_shape'] ?? 'rounded-full' }}" style="border-color: var(--accent-soft);">
                            <img src="{{ $event->cover_photo_url }}" alt="{{ $event->couple_names }}" class="h-full w-full object-cover">
                        </div>
                    @endif

                    <h1 class="snap-heading text-3xl font-bold leading-tight">
                        {{ $event->couple_names }}
                    </h1>

                    <p class="snap-muted mt-1.5 text-sm">
                        {{ $event->event_date?->translatedFormat('d F Y') }}
                    </p>

                    @if ($event->welcome_message)
                        <p class="snap-muted mt-4 text-sm leading-relaxed">
                            {{ $event->welcome_message }}
                        </p>
                    @endif

                    <form wire:submit="startSession" class="mt-6 space-y-3 text-left">
                        <div>
                            <label for="guest_name" class="snap-muted mb-1.5 block text-xs font-semibold uppercase tracking-wider">
                                Nama Lengkap Anda
                            </label>
                            <input
                                id="guest_name"
                                type="text"
                                wire:model="guestName"
                                required
                                placeholder="Contoh: Rina Wijaya"
                                class="snap-input w-full rounded-xl px-4 py-3 text-base outline-none transition"
                            >
                            @error('guestName')
                                <p class="mt-1.5 text-xs font-medium text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="snap-btn-accent w-full rounded-xl py-3.5 text-base font-semibold shadow-sm transition active:scale-[0.98] disabled:opacity-60"
                        >
                            <span wire:loading.remove wire:target="startSession">
                                {{ $event->enable_greeting_video ? 'Mulai & Rekam Ucapan' : 'Buka Kamera Acara' }}
                            </span>
                            <span wire:loading wire:target="startSession">Menyiapkan Sesi...</span>
                        </button>
                    </form>

                    <div class="snap-muted mt-5 space-y-1 text-xs">
                        <p>Kuota kamera Anda: <span class="font-semibold" style="color: var(--text-primary);">{{ $event->max_photos }} Foto</span></p>
                        <p class="opacity-85">Gunakan browser utama (Chrome/Safari) agar sesi &amp; hasil fotomu tetap tersimpan.</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Top Navigation Bar untuk Tamu Aktif -->
        <div class="sticky top-0 z-30 border-b backdrop-blur-md" style="border-color: var(--card-border); background-color: var(--surface);">
            <div class="mx-auto max-w-md px-4 py-2.5">
                <div class="flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="truncate text-[11px] font-semibold uppercase tracking-wider" style="color: var(--accent-color);">
                            {{ $event->couple_names }}
                        </p>
                        <p class="truncate text-sm font-bold" style="color: var(--text-primary);">
                            Halo, {{ $guestSession->guest_name }}
                        </p>
                    </div>

                    <span class="snap-badge-accent shrink-0 rounded-full px-2.5 py-1 text-[11px] font-bold">
                        {{ $photos->count() }} / {{ $event->max_photos }} Foto
                    </span>
                </div>

                <div class="mt-2 grid gap-1 rounded-xl p-1 {{ ($event->enable_greeting_video && ! $guestSession->has_recorded_video) ? 'grid-cols-4' : 'grid-cols-3' }}" style="background-color: var(--bg-primary);">
                    @if ($event->enable_greeting_video && ! $guestSession->has_recorded_video)
                        <button
                            type="button"
                            wire:click="setStage('video')"
                            class="rounded-lg px-2 py-1.5 text-center text-xs font-semibold transition {{ $stage === 'video' ? 'snap-btn-accent shadow-xs' : 'snap-muted' }}"
                        >
                            Ucapan
                        </button>
                    @endif
                    <button
                        type="button"
                        wire:click="setStage('camera')"
                        class="rounded-lg px-2 py-1.5 text-center text-xs font-semibold transition {{ $stage === 'camera' ? 'snap-btn-accent shadow-xs' : 'snap-muted' }}"
                    >
                        Kamera
                    </button>
                    <button
                        type="button"
                        wire:click="setStage('gallery')"
                        class="rounded-lg px-2 py-1.5 text-center text-xs font-semibold transition {{ $stage === 'gallery' ? 'snap-btn-accent shadow-xs' : 'snap-muted' }}"
                    >
                        Hasil Fotoku ({{ $photos->count() }})
                    </button>
                    <button
                        type="button"
                        wire:click="setStage('photobooth')"
                        class="rounded-lg px-2 py-1.5 text-center text-xs font-semibold transition {{ $stage === 'photobooth' ? 'snap-btn-accent shadow-xs' : 'snap-muted' }}"
                    >
                        Photobooth
                    </button>
                </div>
            </div>
        </div>

        @if ($stage === 'video')
            <!-- Tahap 1: Modul Rekam Video Ucapan -->
            <div
                wire:key="guest-video-{{ $guestSession->id }}"
                x-data="snapmomenVideoRecorder({
                    uploadUrl: '{{ route('guest.media.video', ['slug' => $event->slug]) }}',
                    csrfToken: '{{ csrf_token() }}',
                    deviceToken: '{{ $deviceToken }}',
                    maxSeconds: 30,
                    eventId: {{ $event->id }}
                })"
                class="relative mx-auto max-w-md px-4 py-5"
            >
                <x-guest.theme-ornament :theme-key="$event->theme" />

                <div class="snap-card snap-fade-up relative z-10 overflow-hidden p-4 sm:p-5">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="snap-badge-accent inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold uppercase tracking-wider">
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                Video Ucapan • Maks 30 Detik
                            </span>
                            <h2 class="snap-heading mt-2 text-lg font-bold leading-snug">
                                Kirim Ucapan untuk {{ $event->couple_names }}
                            </h2>
                            <p class="snap-muted mt-0.5 text-xs">
                                Rekam doa atau pesan hangat singkat dari {{ $guestSession->guest_name }}.
                            </p>
                        </div>
                    </div>

                    <!-- Kotak Viewfinder Video (Abu-abu saat belum diizinkan) -->
                    <div
                        class="relative mt-4 aspect-[3/4] w-full overflow-hidden rounded-2xl transition-colors duration-300"
                        :class="(!cameraReady && !switchingCamera && !previewUrl)
                            ? 'border-2 border-dashed border-slate-300 bg-slate-200'
                            : 'bg-slate-950 shadow-inner ring-1 ring-black/10'"
                    >
                        <video
                            x-ref="liveVideo"
                            x-show="cameraReady && !previewUrl"
                            playsinline
                            muted
                            autoplay
                            class="h-full w-full object-cover"
                            :class="facingMode === 'user' ? '-scale-x-100' : ''"
                        ></video>

                        <video
                            x-ref="previewVideo"
                            x-show="previewUrl"
                            x-bind:src="previewUrl"
                            playsinline
                            controls
                            preload="metadata"
                            class="h-full w-full bg-black object-cover"
                            style="display: none;"
                        ></video>

                        <!-- Kotak Abu-Abu Permintaan Izin Kamera -->
                        <div
                            x-show="!cameraReady && !switchingCamera && !previewUrl"
                            :class="deniedPulse ? 'snap-shake' : ''"
                            class="absolute inset-0 flex flex-col items-center justify-center bg-slate-200 p-6 text-center text-slate-700"
                        >
                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-300/80 text-slate-600 shadow-inner">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                            </div>

                            <h3
                                class="mt-4 text-base font-bold text-slate-800"
                                x-text="requestingCamera ? 'Meminta Izin Kamera...' : 'Izin Kamera Diperlukan'"
                            ></h3>

                            <p
                                class="mt-1.5 max-w-[260px] text-xs leading-relaxed text-slate-600"
                                x-text="cameraError || 'Izinkan akses kamera & mikrofon agar Anda dapat merekam video ucapan.'"
                            ></p>

                            <button
                                type="button"
                                @click="requestCamera(false)"
                                :disabled="requestingCamera"
                                class="snap-btn-accent mt-5 inline-flex items-center gap-2 rounded-xl px-5 py-3 text-xs font-bold shadow-md transition active:scale-95 disabled:opacity-60"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                <span x-text="requestingCamera ? 'Menunggu Izin...' : 'Izinkan Kamera'"></span>
                            </button>

                            <p
                                x-show="permissionDenied && !requestingCamera"
                                class="mt-3.5 max-w-[265px] rounded-xl bg-white/80 px-3 py-2 text-[11px] leading-snug text-slate-600 shadow-2xs"
                                style="display: none;"
                            >
                                Jika popup tidak muncul, ketuk ikon <strong>gembok / pengaturan</strong> di bilah alamat browser atas, aktifkan <strong>Kamera</strong>, lalu ketuk <strong>Izinkan Kamera</strong>.
                            </p>
                        </div>

                        <!-- Transisi Balik Kamera -->
                        <div
                            x-show="switchingCamera && !previewUrl"
                            class="absolute inset-0 z-20 flex flex-col items-center justify-center bg-slate-950/75 text-white backdrop-blur-xs"
                            style="display: none;"
                        >
                            <svg class="h-8 w-8 animate-spin text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <span class="mt-2 text-xs font-medium text-slate-200">Membalik kamera...</span>
                        </div>

                        <!-- HUD Kamera Video Aktif -->
                        <div x-show="cameraReady && !previewUrl" class="pointer-events-none absolute inset-0" style="display: none;">
                            <div x-show="recording" class="absolute inset-x-0 top-0 h-1.5 bg-white/20" style="display: none;">
                                <div
                                    class="h-full bg-rose-500 transition-all duration-1000 ease-linear"
                                    :style="'width: ' + progressPercent + '%'"
                                ></div>
                            </div>

                            <div class="absolute left-3.5 top-12 h-5 w-5 rounded-tl-lg border-l-2 border-t-2 border-white/40"></div>
                            <div class="absolute right-3.5 top-12 h-5 w-5 rounded-tr-lg border-r-2 border-t-2 border-white/40"></div>
                            <div class="absolute bottom-3.5 left-3.5 h-5 w-5 rounded-bl-lg border-b-2 border-l-2 border-white/40"></div>
                            <div class="absolute bottom-3.5 right-3.5 h-5 w-5 rounded-br-lg border-b-2 border-r-2 border-white/40"></div>

                            <div class="pointer-events-auto absolute inset-x-3 top-3 flex items-center justify-between gap-2">
                                <div
                                    x-show="!recording"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-black/50 px-3 py-1.5 text-[11px] font-semibold text-white backdrop-blur-md"
                                >
                                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                    <span x-text="hasAudio ? 'Siap • 00:30' : 'Siap • Tanpa Suara'"></span>
                                </div>

                                <div
                                    x-show="recording"
                                    class="inline-flex items-center gap-2 rounded-full bg-rose-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-lg"
                                    style="display: none;"
                                >
                                    <span class="h-2 w-2 animate-pulse rounded-full bg-white"></span>
                                    <span>REC</span>
                                    <span class="font-mono" x-text="formatClock(elapsedSeconds) + ' / ' + formatClock(maxSeconds)"></span>
                                </div>

                                <button
                                    type="button"
                                    x-show="!recording"
                                    @click="switchCamera()"
                                    :disabled="switchingCamera"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-black/50 px-3 py-1.5 text-[11px] font-semibold text-white backdrop-blur-md transition hover:bg-black/70 active:scale-95"
                                    title="Balik Kamera Depan / Belakang"
                                >
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    <span x-text="facingMode === 'user' ? 'Depan' : 'Belakang'"></span>
                                </button>
                            </div>
                        </div>

                        <div
                            x-show="previewUrl && !showCelebration"
                            class="pointer-events-none absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-black/60 px-3 py-1 text-[11px] font-semibold text-white backdrop-blur-md"
                            style="display: none;"
                        >
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            <span x-text="'Pratinjau • ' + recordedDuration + ' detik'"></span>
                        </div>

                        <div
                            x-show="showCelebration"
                            x-transition.opacity
                            class="absolute inset-0 z-30 flex flex-col items-center justify-center bg-emerald-600/95 text-white"
                            style="display: none;"
                        >
                            <div class="snap-celebrate-pop relative flex flex-col items-center">
                                <span class="snap-sparkle absolute -left-8 -top-4 h-2.5 w-2.5 rounded-full bg-amber-300"></span>
                                <span class="snap-sparkle absolute -right-8 -top-2 h-2 w-2 rounded-full bg-rose-200" style="animation-delay: 200ms;"></span>
                                <span class="snap-sparkle absolute -bottom-2 -right-6 h-2.5 w-2.5 rounded-full bg-white" style="animation-delay: 400ms;"></span>
                                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-white/20">
                                    <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <p class="mt-3 text-lg font-bold">Ucapan Terkirim!</p>
                                <p class="mt-1 text-xs text-emerald-100">Membuka kamera foto...</p>
                            </div>
                        </div>
                    </div>

                    <p x-show="uploadError" x-text="uploadError" class="mt-3 text-center text-xs font-medium text-rose-500" style="display: none;"></p>

                    <div class="mt-4">
                        <template x-if="!previewUrl">
                            <div>
                                <div class="grid grid-cols-3 items-center">
                                    <div class="flex justify-start">
                                        <button
                                            type="button"
                                            wire:click="skipVideo"
                                            :disabled="recording"
                                            class="flex flex-col items-center gap-1 rounded-2xl px-3 py-2 text-xs font-semibold transition active:scale-95 disabled:opacity-40"
                                            style="color: var(--text-muted);"
                                        >
                                            <span class="flex h-11 w-11 items-center justify-center rounded-2xl border transition" style="border-color: var(--card-border); background-color: var(--bg-primary); color: var(--text-primary);">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                                                </svg>
                                            </span>
                                            <span class="text-[11px]">Lewati</span>
                                        </button>
                                    </div>

                                    <div class="flex flex-col items-center">
                                        <button
                                            type="button"
                                            x-show="!recording"
                                            @click="startRecording()"
                                            :disabled="!cameraReady"
                                            class="flex h-[74px] w-[74px] items-center justify-center rounded-full border-4 p-1.5 shadow-sm transition active:scale-90 disabled:cursor-not-allowed disabled:opacity-40"
                                            :class="cameraReady ? 'border-rose-500/80' : 'border-slate-300'"
                                            title="Mulai Rekam Video"
                                        >
                                            <span
                                                class="h-full w-full rounded-full transition"
                                                :class="cameraReady ? 'bg-rose-600 shadow-inner' : 'bg-slate-400'"
                                            ></span>
                                        </button>

                                        <button
                                            type="button"
                                            x-show="recording"
                                            @click="stopRecording()"
                                            class="flex h-[74px] w-[74px] items-center justify-center rounded-full border-4 border-rose-500 p-4 shadow-md transition active:scale-90"
                                            style="display: none;"
                                            title="Selesai Merekam"
                                        >
                                            <span class="h-full w-full rounded-md bg-rose-600"></span>
                                        </button>
                                    </div>

                                    <div class="flex justify-end">
                                        <button
                                            type="button"
                                            @click="switchCamera()"
                                            :disabled="!cameraReady || recording || switchingCamera"
                                            class="flex flex-col items-center gap-1 rounded-2xl px-3 py-2 text-xs font-semibold transition active:scale-95 disabled:cursor-not-allowed disabled:opacity-40"
                                            style="color: var(--text-muted);"
                                            title="Balik Kamera Depan / Belakang"
                                        >
                                            <span class="flex h-11 w-11 items-center justify-center rounded-2xl border transition" style="border-color: var(--card-border); background-color: var(--bg-primary); color: var(--text-primary);">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                </svg>
                                            </span>
                                            <span class="text-[11px]" x-text="facingMode === 'user' ? 'Depan' : 'Belakang'"></span>
                                        </button>
                                    </div>
                                </div>

                                <p
                                    class="snap-muted mt-2 text-center text-[11px] font-medium"
                                    x-text="!cameraReady
                                        ? 'Izinkan kamera terlebih dahulu untuk mulai merekam'
                                        : (recording ? 'Sedang merekam... Ketuk tombol tengah untuk berhenti' : 'Ketuk tombol merah untuk merekam ucapan')"
                                ></p>
                            </div>
                        </template>

                        <template x-if="previewUrl">
                            <div class="space-y-2.5">
                                <div class="grid grid-cols-2 gap-3">
                                    <button
                                        type="button"
                                        @click="retake()"
                                        :disabled="uploading"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-xl border py-3 text-sm font-semibold transition active:scale-[0.98] disabled:opacity-50"
                                        style="border-color: var(--card-border); color: var(--text-primary);"
                                    >
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                        </svg>
                                        <span>Rekam Ulang</span>
                                    </button>

                                    <button
                                        type="button"
                                        @click="uploadVideo()"
                                        :disabled="uploading"
                                        class="snap-btn-accent inline-flex items-center justify-center gap-1.5 rounded-xl py-3 text-sm font-semibold shadow-sm transition active:scale-[0.98] disabled:opacity-60"
                                    >
                                        <span x-show="!uploading">Kirim &amp; Lanjut</span>
                                        <span x-show="uploading" style="display: none;">Mengirim...</span>
                                    </button>
                                </div>

                                <button
                                    type="button"
                                    x-show="!uploading"
                                    wire:click="skipVideo"
                                    class="snap-muted w-full py-1.5 text-xs font-medium underline opacity-75 hover:opacity-100"
                                >
                                    Lewati &amp; Langsung ke Kamera Foto
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        @elseif ($stage === 'camera')
            <!-- Tahap 2: Kamera Disposable + 10 Efek & Shutter Geser Bergaya Instagram -->
            <div
                wire:key="guest-camera-{{ $guestSession->id }}"
                wire:ignore
                x-data="snapmomenPhotoCamera({
                    uploadUrl: '{{ route('guest.media.photos', ['slug' => $event->slug]) }}',
                    csrfToken: '{{ csrf_token() }}',
                    deviceToken: '{{ $deviceToken }}',
                    maxPhotos: {{ $event->max_photos }},
                    initialTaken: {{ $guestSession->photos_taken }},
                    initialThumbUrl: '{{ $photos->isNotEmpty() ? route('guest.media.thumb', ['slug' => $event->slug, 'mediaItem' => $photos->first()->id, 'device_token' => $deviceToken]) : '' }}',
                    eventId: {{ $event->id }}
                })"
                class="relative mx-auto max-w-md px-4 py-4"
            >
                <x-guest.theme-ornament :theme-key="$event->theme" />

                <div class="snap-card snap-fade-up relative z-10 overflow-hidden p-4 sm:p-5">
                    <!-- Header Kamera & Indikator Film Kuota Foto -->
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <p class="snap-muted text-[10px] font-semibold uppercase tracking-widest">
                                    Kamera Sekali Pakai
                                </p>
                                <h2 class="snap-heading text-base font-bold leading-snug">
                                    Kuota {{ $event->max_photos }} Foto / Orang
                                </h2>
                            </div>

                            <div class="snap-badge-accent inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold">
                                <span
                                    class="h-2 w-2 rounded-full"
                                    :class="remaining > 0 ? 'bg-emerald-500' : 'bg-rose-500'"
                                ></span>
                                <span x-text="'Sisa ' + remaining + ' / ' + maxPhotos + ' Foto'"></span>
                            </div>
                        </div>

                        <!-- Slot Roll Film Visual -->
                        <div class="mt-2.5">
                            @if ($event->max_photos <= 15)
                                <div
                                    class="grid gap-1"
                                    style="grid-template-columns: repeat({{ max(1, $event->max_photos) }}, minmax(0, 1fr));"
                                >
                                    @for ($slot = 1; $slot <= $event->max_photos; $slot++)
                                        <span
                                            class="h-2 rounded-full transition-all duration-300"
                                            :class="{{ $slot }} <= photosTaken
                                                ? 'opacity-100'
                                                : ({{ $slot }} <= (photosTaken + pendingCount) ? 'animate-pulse bg-amber-400' : 'bg-slate-300/60')"
                                            :style="{{ $slot }} <= photosTaken ? 'background-color: var(--accent-color);' : ''"
                                        ></span>
                                    @endfor
                                </div>
                            @else
                                <div class="h-2 w-full overflow-hidden rounded-full bg-slate-300/60">
                                    <div
                                        class="h-full rounded-full transition-all duration-300"
                                        :style="'width: ' + quotaPercent + '%; background-color: var(--accent-color);'"
                                    ></div>
                                </div>
                            @endif

                            <div class="mt-1.5 flex items-center justify-between text-[11px]">
                                <span class="snap-muted font-medium" x-text="photosTaken + ' dari ' + maxPhotos + ' foto terpakai'"></span>

                                <span
                                    x-show="pendingCount > 0"
                                    class="font-semibold text-amber-500"
                                    style="display: none;"
                                    x-text="'Menyimpan ' + pendingCount + ' foto...'"
                                ></span>

                                <span
                                    x-show="justSaved && pendingCount === 0"
                                    x-transition.opacity
                                    class="font-semibold text-emerald-500"
                                    style="display: none;"
                                    x-text="'✓ Foto #' + lastSavedNumber + ' tersimpan!'"
                                ></span>

                                <span
                                    x-show="pendingCount === 0 && !justSaved && cameraReady && remaining > 0"
                                    class="snap-muted"
                                    style="display: none;"
                                    x-text="'Efek: ' + activeEffect.name"
                                ></span>
                            </div>
                        </div>
                    </div>

                    <!-- Kotak Viewfinder Foto (Abu-abu saat belum diizinkan) -->
                    <div
                        class="relative mt-3 aspect-[3/4] w-full overflow-hidden rounded-2xl transition-colors duration-300"
                        :class="(remaining > 0 && !cameraReady && !switchingCamera)
                            ? 'border-2 border-dashed border-slate-300 bg-slate-200'
                            : 'bg-slate-950 shadow-inner ring-1 ring-black/10'"
                    >
                        <!-- Live Camera Video dengan Filter Efek Realtime -->
                        <video
                            x-ref="cameraVideo"
                            x-show="remaining > 0 && cameraReady"
                            playsinline
                            muted
                            autoplay
                            class="h-full w-full object-cover transition-[filter] duration-200"
                            :class="facingMode === 'user' ? '-scale-x-100' : ''"
                            :style="'filter: ' + (activeEffect.videoFilter || 'none')"
                        ></video>

                        <!-- Lapisan Beauty Glow / Vignette Live Overlay -->
                        <div
                            x-show="remaining > 0 && cameraReady && activeEffect.overlayCss"
                            class="pointer-events-none absolute inset-0 transition-all duration-300"
                            :style="activeEffect.overlayCss"
                            style="display: none;"
                        ></div>

                        <!-- Kotak Abu-Abu Permintaan Izin Kamera (Tampil terus sampai diizinkan) -->
                        <div
                            x-show="remaining > 0 && !cameraReady && !switchingCamera"
                            :class="deniedPulse ? 'snap-shake' : ''"
                            class="absolute inset-0 flex flex-col items-center justify-center bg-slate-200 p-6 text-center text-slate-700"
                        >
                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-300/80 text-slate-600 shadow-inner">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>

                            <h3
                                class="mt-4 text-base font-bold text-slate-800"
                                x-text="requestingCamera ? 'Meminta Izin Kamera...' : 'Izin Kamera Diperlukan'"
                            ></h3>

                            <p
                                class="mt-1.5 max-w-[260px] text-xs leading-relaxed text-slate-600"
                                x-text="cameraError || 'Izinkan akses kamera browser untuk mulai memotret momen acara ini.'"
                            ></p>

                            <button
                                type="button"
                                @click="requestCamera(false)"
                                :disabled="requestingCamera"
                                class="snap-btn-accent mt-5 inline-flex items-center gap-2 rounded-xl px-5 py-3 text-xs font-bold shadow-md transition active:scale-95 disabled:opacity-60"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span x-text="requestingCamera ? 'Menunggu Izin...' : 'Izinkan Kamera'"></span>
                            </button>

                            <p
                                x-show="permissionDenied && !requestingCamera"
                                class="mt-3.5 max-w-[265px] rounded-xl bg-white/80 px-3 py-2 text-[11px] leading-snug text-slate-600 shadow-2xs"
                                style="display: none;"
                            >
                                Jika popup tidak muncul, ketuk ikon <strong>gembok / pengaturan</strong> di bilah alamat browser atas, aktifkan <strong>Kamera</strong>, lalu ketuk <strong>Izinkan Kamera</strong>.
                            </p>
                        </div>

                        <!-- Transisi Balik Kamera -->
                        <div
                            x-show="switchingCamera && remaining > 0"
                            class="absolute inset-0 z-20 flex flex-col items-center justify-center bg-slate-950/75 text-white backdrop-blur-xs"
                            style="display: none;"
                        >
                            <svg class="h-8 w-8 animate-spin text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <span class="mt-2 text-xs font-medium text-slate-200">Membalik kamera...</span>
                        </div>

                        <!-- HUD Viewfinder Disposable saat Kamera Siap -->
                        <div
                            x-show="remaining > 0 && cameraReady"
                            class="pointer-events-none absolute inset-0"
                            style="display: none;"
                        >
                            <div class="absolute left-3.5 top-12 h-5 w-5 rounded-tl-lg border-l-2 border-t-2 border-white/40"></div>
                            <div class="absolute right-3.5 top-12 h-5 w-5 rounded-tr-lg border-r-2 border-t-2 border-white/40"></div>
                            <div class="absolute bottom-3.5 left-3.5 h-5 w-5 rounded-bl-lg border-b-2 border-l-2 border-white/40"></div>
                            <div class="absolute bottom-3.5 right-3.5 h-5 w-5 rounded-br-lg border-b-2 border-r-2 border-white/40"></div>

                            <!-- HUD Atas: Nomor Frame Film & Tombol Cepat Flip -->
                            <div class="pointer-events-auto absolute inset-x-3 top-3 flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-black/50 px-3 py-1 font-mono text-[11px] font-bold tracking-wider text-amber-300 backdrop-blur-md">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                    <span x-text="'FRAME ' + String(nextFrameNumber).padStart(2, '0') + '/' + String(maxPhotos).padStart(2, '0')"></span>
                                </span>

                                <button
                                    type="button"
                                    @click="switchCamera()"
                                    :disabled="switchingCamera"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-black/50 px-3 py-1.5 text-[11px] font-semibold text-white backdrop-blur-md transition hover:bg-black/70 active:scale-95"
                                    title="Balik Kamera Depan / Belakang"
                                >
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    <span x-text="facingMode === 'user' ? 'Depan' : 'Belakang'"></span>
                                </button>
                            </div>

                            <!-- Toast Nama Efek Saat Digeser -->
                            <div
                                x-show="effectToastVisible"
                                x-transition.opacity
                                class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-2xl bg-black/65 px-4 py-2 text-center text-white backdrop-blur-md"
                                style="display: none;"
                            >
                                <p class="text-xs font-bold" x-text="activeEffect.icon + ' ' + activeEffect.name"></p>
                                <p class="text-[10px] text-slate-200" x-text="activeEffect.hint"></p>
                            </div>
                        </div>

                        <!-- Animasi Blitz / Shutter Flash -->
                        <div
                            x-show="flashActive"
                            x-transition.opacity.duration.150ms
                            class="pointer-events-none absolute inset-0 z-30 bg-white"
                            style="display: none;"
                        ></div>

                        <!-- Tampilan saat Kuota Foto Penuh -->
                        <div
                            x-show="remaining <= 0"
                            class="snap-celebrate-pop absolute inset-0 flex flex-col items-center justify-center bg-slate-900 p-6 text-center text-white"
                            style="display: none;"
                        >
                            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-300">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="mt-3 rounded-full bg-white/10 px-3 py-1 font-mono text-[11px] font-semibold text-amber-300">
                                {{ $event->max_photos }} / {{ $event->max_photos }} FOTO SELESAI
                            </span>
                            <h2 class="mt-3 text-xl font-bold">Kuota Foto Terpenuhi!</h2>
                            <p class="mt-2 text-xs leading-relaxed text-slate-300">
                                Terima kasih {{ $guestSession->guest_name }} telah mengabadikan momen spesial untuk {{ $event->couple_names }}.
                            </p>
                            <div class="mt-5 flex flex-wrap items-center justify-center gap-2.5">
                                <button
                                    type="button"
                                    wire:click="setStage('photobooth')"
                                    class="snap-btn-accent rounded-xl px-4 py-3 text-xs font-bold shadow-md transition active:scale-[0.98]"
                                >
                                    Buat Template Photobooth
                                </button>
                                <button
                                    type="button"
                                    wire:click="setStage('gallery')"
                                    class="rounded-xl border border-white/25 bg-white/10 px-4 py-3 text-xs font-semibold text-white transition active:scale-[0.98]"
                                >
                                    Hasil Fotoku
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Panel Menu Efek Cepat (10 Preset Efek Wajah, Bibir & Tone) -->
                    <div
                        x-show="showEffectMenu && remaining > 0"
                        x-transition
                        class="mt-3 rounded-2xl border p-3"
                        style="border-color: var(--card-border); background-color: var(--bg-primary); display: none;"
                    >
                        <div class="mb-2 flex items-center justify-between">
                            <span class="text-[11px] font-bold uppercase tracking-wider" style="color: var(--text-primary);">
                                Pilih Preset Efek (10 Efek)
                            </span>
                            <button
                                type="button"
                                x-show="activeEffectIndex !== 0"
                                @click="selectEffect(0)"
                                class="text-[11px] font-semibold underline"
                                style="color: var(--accent-color);"
                            >
                                Reset Normal
                            </button>
                        </div>

                        <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1">
                            <template x-for="(fx, idx) in effects" :key="fx.id">
                                <button
                                    type="button"
                                    @click="selectEffect(idx)"
                                    class="flex shrink-0 items-center gap-1.5 rounded-xl border px-3 py-2 text-xs font-semibold transition active:scale-95"
                                    :class="activeEffectIndex === idx ? 'snap-btn-accent border-transparent shadow-xs' : ''"
                                    :style="activeEffectIndex !== idx ? 'border-color: var(--card-border); background-color: var(--surface); color: var(--text-primary);' : ''"
                                >
                                    <span x-text="fx.icon"></span>
                                    <span x-text="fx.name"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Bar Coba Ulang Jika Gagal Upload -->
                    <div
                        x-show="failedItems.length > 0"
                        class="mt-3 flex items-center justify-between rounded-xl border border-rose-500/30 bg-rose-500/10 px-3.5 py-2.5 text-xs text-rose-600"
                        style="display: none;"
                    >
                        <span class="font-medium" x-text="failedItems.length + ' foto belum terkirim.'"></span>
                        <button type="button" @click="retryFailed()" class="rounded-lg bg-rose-600 px-3 py-1 font-semibold text-white transition active:scale-95">
                            Coba Ulang
                        </button>
                    </div>

                    <!-- Carousel Tombol Bulat Shutter Geser ala Instagram (Geser = Pilih Efek, Ketuk Tengah = Jepret) -->
                    <div class="mt-3" x-show="remaining > 0">
                        <div class="mb-1 flex items-center justify-center gap-1.5 text-center">
                            <span
                                class="snap-badge-accent inline-flex items-center gap-1 rounded-full px-3 py-0.5 text-[11px] font-bold"
                                x-text="activeEffect.icon + ' ' + activeEffect.name + ' • ' + activeEffect.hint"
                            ></span>
                        </div>

                        <div
                            class="relative h-[86px] w-full select-none"
                            :class="(!cameraReady || remaining <= 0) ? 'opacity-45' : ''"
                        >
                            <!-- Cincin Shutter Tengah Tetap (Gaya Instagram) -->
                            <div
                                class="pointer-events-none absolute left-1/2 top-1/2 z-20 h-[76px] w-[76px] -translate-x-1/2 -translate-y-1/2 rounded-full border-4 shadow-md transition-transform duration-150"
                                :class="capturing ? 'scale-90' : 'scale-100'"
                                :style="cameraReady ? 'border-color: var(--accent-color);' : 'border-color: #cbd5e1;'"
                            ></div>

                            <!-- Track Horizontal Lingkaran Efek yang Bisa Digeser -->
                            <div
                                x-ref="effectWheel"
                                @scroll.passive="onEffectScroll()"
                                @mousedown="startWheelDrag($event)"
                                @mousemove.window="moveWheelDrag($event)"
                                @mouseup.window="endWheelDrag()"
                                @wheel.prevent="onWheelHorizontal($event)"
                                class="no-scrollbar flex h-full w-full snap-x snap-mandatory items-center overflow-x-auto"
                                :class="isDraggingWheel ? 'cursor-grabbing' : 'cursor-grab'"
                                style="padding-left: calc(50% - 34px); padding-right: calc(50% - 34px);"
                            >
                                <template x-for="(fx, idx) in effects" :key="'orb-' + fx.id">
                                    <div class="flex w-[68px] shrink-0 snap-center items-center justify-center">
                                        <button
                                            type="button"
                                            @click="onEffectOrbTap(idx)"
                                            :disabled="!cameraReady && idx === activeEffectIndex"
                                            class="relative flex items-center justify-center rounded-full font-bold shadow-sm transition-all duration-200 active:scale-90"
                                            :class="activeEffectIndex === idx
                                                ? 'h-[58px] w-[58px] ring-2 ring-white/80'
                                                : 'h-[44px] w-[44px] opacity-75 hover:opacity-100'"
                                            :style="'background: ' + fx.orbBg + '; color: ' + fx.orbText + ';'"
                                            :title="activeEffectIndex === idx ? ('Ambil Foto (' + fx.name + ')') : ('Pilih Efek ' + fx.name)"
                                        >
                                            <!-- Ikon Kamera saat Normal berada di tengah cincin shutter -->
                                            <template x-if="idx === 0 && activeEffectIndex === 0">
                                                <svg class="h-6 w-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                </svg>
                                            </template>
                                            <template x-if="!(idx === 0 && activeEffectIndex === 0)">
                                                <span :class="activeEffectIndex === idx ? 'text-xl' : 'text-base'" x-text="fx.icon"></span>
                                            </template>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <p
                            class="snap-muted text-center text-[11px] font-medium"
                            x-text="!cameraReady
                                ? 'Ketuk Izinkan Kamera di kotak abu-abu atas untuk mulai'
                                : 'Geser tombol bulat untuk pilih efek • Ketuk tengah untuk jepret'"
                        ></p>
                    </div>

                    <!-- Bar Bawah Kamera: Hasil Foto • Tombol Menu Efek • Balik Kamera -->
                    <div class="mt-3 grid grid-cols-3 items-center border-t pt-3" style="border-color: var(--card-border);">
                        <!-- Kiri: Thumbnail & Galeri Hasil Fotoku -->
                        <div class="flex justify-start">
                            <button
                                type="button"
                                wire:click="setStage('gallery')"
                                class="flex items-center gap-2 rounded-xl px-2 py-1.5 text-left text-xs font-semibold transition active:scale-95"
                                style="color: var(--text-primary);"
                            >
                                <span class="relative flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl border shadow-2xs" style="border-color: var(--card-border); background-color: var(--bg-primary);">
                                    <template x-if="latestThumbUrl">
                                        <img :src="latestThumbUrl" alt="Foto Terakhir" class="h-full w-full object-cover">
                                    </template>
                                    <template x-if="!latestThumbUrl">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </template>
                                    <span
                                        x-show="photosTaken > 0"
                                        class="snap-btn-accent absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-bl-md px-1 text-[9px] font-bold"
                                        style="display: none;"
                                        x-text="photosTaken"
                                    ></span>
                                </span>
                                <span class="text-[11px] font-semibold">Galeri</span>
                            </button>
                        </div>

                        <!-- Tengah: Toggle Menu Efek Lengkap -->
                        <div class="flex justify-center">
                            <button
                                type="button"
                                @click="showEffectMenu = !showEffectMenu"
                                :disabled="remaining <= 0"
                                class="inline-flex items-center gap-1.5 rounded-xl border px-3 py-2 text-xs font-semibold transition active:scale-95 disabled:opacity-40"
                                :class="showEffectMenu ? 'snap-btn-accent border-transparent shadow-xs' : ''"
                                :style="!showEffectMenu ? 'border-color: var(--card-border); background-color: var(--bg-primary); color: var(--text-primary);' : ''"
                            >
                                <span>✨</span>
                                <span>Menu Efek</span>
                            </button>
                        </div>

                        <!-- Kanan: Balik Kamera Depan / Belakang -->
                        <div class="flex justify-end">
                            <button
                                type="button"
                                @click="switchCamera()"
                                :disabled="remaining <= 0 || !cameraReady || switchingCamera"
                                class="inline-flex items-center gap-1.5 rounded-xl border px-3 py-2 text-xs font-semibold transition active:scale-95 disabled:cursor-not-allowed disabled:opacity-40"
                                style="border-color: var(--card-border); background-color: var(--bg-primary); color: var(--text-primary);"
                                title="Balik Kamera Depan / Belakang"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                <span class="text-[11px]" x-text="facingMode === 'user' ? 'Depan' : 'Belakang'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($stage === 'photobooth')
            <!-- Tahap 4: Studio Ekspor Foto & Template Photobooth (1x3, 3x1, 2x3, dll) -->
            @php
                $photoboothPhotos = $photos->reverse()->values()->map(fn ($p, $idx) => [
                    'id' => $p->id,
                    'number' => $idx + 1,
                    'thumbUrl' => route('guest.media.thumb', ['slug' => $event->slug, 'mediaItem' => $p->id, 'device_token' => $deviceToken]),
                    'fullUrl' => route('guest.media.view', ['slug' => $event->slug, 'mediaItem' => $p->id, 'device_token' => $deviceToken]),
                    'downloadUrl' => route('guest.media.download', ['slug' => $event->slug, 'mediaItem' => $p->id]),
                ])->all();
            @endphp

            <div
                wire:key="guest-photobooth-{{ $guestSession->id }}-{{ $photos->count() }}"
                class="relative mx-auto max-w-md space-y-4 px-4 py-5"
            >
                <x-guest.theme-ornament :theme-key="$event->theme" />

                @if ($photos->isEmpty())
                    <div class="snap-card snap-fade-up relative z-10 p-8 text-center">
                        <div class="snap-badge-accent mx-auto flex h-14 w-14 items-center justify-center rounded-2xl text-2xl">
                            🎞️
                        </div>
                        <h2 class="snap-heading mt-4 text-lg font-bold">Belum Ada Foto untuk Photobooth</h2>
                        <p class="snap-muted mt-1.5 text-xs leading-relaxed">
                            Ambil minimal 1 foto terlebih dahulu di kamera untuk menyusun dan mengekspor template Photobooth (1×3, 3×1, 2×3, dan lainnya).
                        </p>
                        <button
                            type="button"
                            wire:click="setStage('camera')"
                            class="snap-btn-accent mt-5 rounded-xl px-5 py-3 text-xs font-bold shadow-sm transition active:scale-95"
                        >
                            Buka Kamera Sekarang
                        </button>
                    </div>
                @else
                    <div
                        x-data="snapmomenPhotobooth({
                            photos: @js($photoboothPhotos),
                            coupleNames: @js($event->couple_names),
                            eventName: @js($event->name),
                            eventDate: @js($event->event_date?->translatedFormat('d F Y') ?? ''),
                            guestName: @js($guestSession->guest_name),
                            slug: @js($event->slug),
                            theme: @js($theme)
                        })"
                        class="space-y-4"
                    >
                        <!-- Kartu Pratinjau & Pilihan Template Photobooth -->
                        <div class="snap-card snap-fade-up relative z-10 p-4 sm:p-5">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <span class="snap-badge-accent inline-block rounded-full px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider">
                                        Studio Ekspor Foto
                                    </span>
                                    <h2 class="snap-heading mt-1.5 text-lg font-bold">
                                        Template Photobooth
                                    </h2>
                                </div>

                                <button
                                    type="button"
                                    @click="fillSlotsAuto(); renderCanvas()"
                                    class="rounded-xl border px-3 py-1.5 text-[11px] font-semibold transition active:scale-95"
                                    style="border-color: var(--card-border); color: var(--text-primary);"
                                >
                                    Susun Otomatis
                                </button>
                            </div>

                            <!-- 1. Pilihan Susunan Template (3x1, 1x3, 2x3, 4x1, 2x2, dll) -->
                            <div class="mt-4">
                                <p class="snap-muted mb-2 text-[11px] font-semibold uppercase tracking-wider">
                                    1. Pilih Susunan Layout
                                </p>
                                <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1">
                                    <template x-for="tpl in templates" :key="tpl.id">
                                        <button
                                            type="button"
                                            @click="selectTemplate(tpl.id)"
                                            class="flex w-[124px] shrink-0 flex-col items-start rounded-xl border p-2.5 text-left transition active:scale-95"
                                            :class="selectedTemplateId === tpl.id ? 'snap-btn-accent border-transparent shadow-sm' : ''"
                                            :style="selectedTemplateId !== tpl.id ? 'border-color: var(--card-border); background-color: var(--bg-primary); color: var(--text-primary);' : ''"
                                        >
                                            <!-- Ikon Miniatur Susunan Baris x Kolom -->
                                            <div
                                                class="mb-2 grid h-8 w-8 gap-0.5 rounded-md border border-current/25 p-1"
                                                :style="'grid-template-columns: repeat(' + tpl.cols + ', minmax(0, 1fr)); grid-template-rows: repeat(' + Math.min(tpl.rows, 4) + ', minmax(0, 1fr));'"
                                            >
                                                <template x-for="n in Math.min(tpl.slots, 8)" :key="n">
                                                    <span class="block rounded-[1px] bg-current opacity-70"></span>
                                                </template>
                                            </div>
                                            <span class="text-xs font-bold leading-tight" x-text="tpl.label"></span>
                                            <span class="mt-0.5 text-[10px] opacity-80" x-text="tpl.badge"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <!-- 2. Live Canvas Pratinjau Photobooth -->
                            <div
                                class="relative mt-4 flex min-h-[280px] flex-col items-center justify-center overflow-hidden rounded-2xl border p-4"
                                style="border-color: var(--card-border); background-color: var(--bg-primary);"
                            >
                                <canvas
                                    x-ref="boothCanvas"
                                    @click="onCanvasTap($event)"
                                    class="max-h-[460px] max-w-full cursor-pointer rounded-lg object-contain shadow-lg transition"
                                    title="Ketuk slot foto untuk mengganti pose"
                                ></canvas>

                                <p class="snap-muted mt-2.5 text-center text-[11px]">
                                    Ketuk kotak foto di pratinjau atau pilih nomor slot di bawah untuk mengganti foto.
                                </p>
                            </div>

                            <!-- 3. Pilihan Warna Bingkai & Label Acara -->
                            <div class="mt-4">
                                <p class="snap-muted mb-2 text-[11px] font-semibold uppercase tracking-wider">
                                    2. Warna Bingkai Photobooth
                                </p>
                                <div class="no-scrollbar flex items-center gap-2 overflow-x-auto pb-1">
                                    <template x-for="fr in frames" :key="fr.id">
                                        <button
                                            type="button"
                                            @click="selectFrame(fr.id)"
                                            class="inline-flex shrink-0 items-center gap-2 rounded-xl border px-3 py-2 text-xs font-semibold transition active:scale-95"
                                            :class="selectedFrameId === fr.id ? 'snap-btn-accent border-transparent shadow-xs' : ''"
                                            :style="selectedFrameId !== fr.id ? 'border-color: var(--card-border); background-color: var(--bg-primary); color: var(--text-primary);' : ''"
                                        >
                                            <span
                                                class="h-4 w-4 rounded-full border"
                                                :style="'background-color: ' + fr.swatch + '; border-color: ' + fr.ring + ';'"
                                            ></span>
                                            <span x-text="fr.label"></span>
                                        </button>
                                    </template>
                                </div>

                                <div class="mt-3 flex flex-wrap gap-3 text-xs">
                                    <label class="inline-flex cursor-pointer items-center gap-2">
                                        <input type="checkbox" x-model="showGuestName" @change="renderCanvas()" class="h-4 w-4 rounded">
                                        <span>Tampilkan Nama Saya</span>
                                    </label>
                                    <label class="inline-flex cursor-pointer items-center gap-2">
                                        <input type="checkbox" x-model="showEventDate" @change="renderCanvas()" class="h-4 w-4 rounded">
                                        <span>Tampilkan Tanggal Acara</span>
                                    </label>
                                </div>
                            </div>

                            <!-- 4. Pengaturan Isi Foto Tiap Slot -->
                            <div class="mt-4 border-t pt-4" style="border-color: var(--card-border);">
                                <p class="snap-muted mb-2 text-[11px] font-semibold uppercase tracking-wider">
                                    3. Pilih Foto untuk <span class="font-bold" style="color: var(--accent-color);" x-text="'Slot ' + (activeSlotIndex + 1)"></span>
                                </p>

                                <!-- Daftar Slot Aktif -->
                                <div class="no-scrollbar mb-3 flex gap-1.5 overflow-x-auto pb-1">
                                    <template x-for="(pId, sIdx) in slotPhotoIds" :key="'slot-' + sIdx">
                                        <button
                                            type="button"
                                            @click="activeSlotIndex = sIdx"
                                            class="shrink-0 rounded-lg border px-2.5 py-1 text-[11px] font-bold transition"
                                            :class="activeSlotIndex === sIdx ? 'snap-btn-accent border-transparent shadow-xs' : ''"
                                            :style="activeSlotIndex !== sIdx ? 'border-color: var(--card-border); background-color: var(--bg-primary); color: var(--text-primary);' : ''"
                                            x-text="'Slot ' + (sIdx + 1) + ' (' + photoNumberForSlot(sIdx) + ')'"
                                        ></button>
                                    </template>
                                </div>

                                <!-- Pilihan Thumbnail Foto Tamu -->
                                <div class="no-scrollbar flex gap-2.5 overflow-x-auto pb-1">
                                    <template x-for="item in photos" :key="'pick-' + item.id">
                                        <button
                                            type="button"
                                            @click="assignPhotoToActiveSlot(item.id)"
                                            class="group relative h-16 w-16 shrink-0 overflow-hidden rounded-xl border-2 transition active:scale-95"
                                            :style="slotPhotoIds[activeSlotIndex] === item.id ? 'border-color: var(--accent-color);' : 'border-color: var(--card-border);'"
                                        >
                                            <img :src="item.thumbUrl" :alt="'Foto #' + item.number" class="h-full w-full object-cover">
                                            <span class="absolute bottom-1 left-1 rounded-md bg-black/65 px-1.5 py-0.5 text-[10px] font-bold text-white" x-text="'#' + item.number"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <!-- 5. Tombol Ekspor & Bagikan -->
                            <div class="mt-5 space-y-2.5">
                                <button
                                    type="button"
                                    @click="downloadPhotobooth()"
                                    :disabled="exporting || rendering"
                                    class="snap-btn-accent flex w-full items-center justify-center gap-2 rounded-xl py-3.5 text-sm font-bold shadow-md transition active:scale-[0.98] disabled:opacity-60"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
                                    </svg>
                                    <span x-text="exporting ? 'Menyiapkan File...' : 'Unduh Foto Photobooth (PNG HD)'"></span>
                                </button>

                                <button
                                    type="button"
                                    x-show="canShareFile"
                                    @click="sharePhotobooth()"
                                    :disabled="exporting || rendering"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl border py-3 text-xs font-bold transition active:scale-[0.98] disabled:opacity-50"
                                    style="border-color: var(--card-border); background-color: var(--bg-primary); color: var(--text-primary); display: none;"
                                >
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                    </svg>
                                    <span>Bagikan ke Instagram / WhatsApp</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @else
            <!-- Tahap 3: Galeri Pribadi (Hasil Fotoku) -->
            <div wire:key="guest-gallery-{{ $guestSession->id }}" class="relative mx-auto max-w-md space-y-5 px-4 py-6">
                <x-guest.theme-ornament :theme-key="$event->theme" />

                @if ($remainingPhotos <= 0)
                    <div class="snap-card snap-fade-up relative z-10 p-4 text-center">
                        <p class="text-sm font-bold">Terima kasih, {{ $guestSession->guest_name }}!</p>
                        <p class="snap-muted mt-1 text-xs">
                            Seluruh kuota {{ $event->max_photos }} jepretan Anda untuk {{ $event->couple_names }} telah terpakai.
                        </p>
                    </div>
                @endif

                @if ($photos->isNotEmpty())
                    <!-- Banner Pintasan Ekspor Template Photobooth -->
                    <div class="snap-card snap-fade-up relative z-10 flex items-center justify-between gap-3 p-4">
                        <div class="min-w-0">
                            <span class="snap-badge-accent inline-block rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider">
                                Fitur Baru
                            </span>
                            <h3 class="snap-heading mt-1 text-sm font-bold">
                                Ekspor Template Photobooth
                            </h3>
                            <p class="snap-muted mt-0.5 text-xs">
                                Susun fotomu jadi strip 1×3, 3×1, kolase 2×3, atau Polaroid siap simpan!
                            </p>
                        </div>
                        <button
                            type="button"
                            wire:click="setStage('photobooth')"
                            class="snap-btn-accent shrink-0 rounded-xl px-3.5 py-2.5 text-xs font-bold shadow-xs transition active:scale-95"
                        >
                            Buat Photobooth
                        </button>
                    </div>
                @endif

                @if ($greetingVideo)
                    <div class="snap-card snap-fade-up relative z-10 p-4">
                        <div class="mb-2 flex items-center justify-between">
                            <h3 class="text-sm font-bold">Video Ucapan Anda</h3>
                            <a
                                href="{{ route('guest.media.download', ['slug' => $event->slug, 'mediaItem' => $greetingVideo->id]) }}"
                                class="snap-btn-accent rounded-lg px-3 py-1 text-xs font-semibold transition active:scale-95"
                            >
                                Unduh Video
                            </a>
                        </div>
                        <video
                            src="{{ route('guest.media.view', ['slug' => $event->slug, 'mediaItem' => $greetingVideo->id]) }}"
                            controls
                            playsinline
                            class="w-full rounded-xl bg-black"
                        ></video>
                    </div>
                @endif

                <div class="snap-card snap-fade-up relative z-10 p-4">
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <h2 class="snap-heading text-base font-bold">Hasil Fotoku</h2>
                            <p class="snap-muted text-xs">
                                {{ $photos->count() }} dari {{ $event->max_photos }} foto tersimpan
                            </p>
                        </div>

                        @if ($remainingPhotos > 0)
                            <button
                                type="button"
                                wire:click="setStage('camera')"
                                class="snap-btn-accent rounded-xl px-3.5 py-2 text-xs font-semibold transition active:scale-95"
                            >
                                + Ambil Foto ({{ $remainingPhotos }})
                            </button>
                        @endif
                    </div>

                    @if ($photos->isEmpty())
                        <div class="rounded-xl border border-dashed p-8 text-center" style="border-color: var(--card-border);">
                            <p class="snap-muted text-sm font-medium">Belum ada foto yang Anda ambil.</p>
                            @if ($remainingPhotos > 0)
                                <button
                                    type="button"
                                    wire:click="setStage('camera')"
                                    class="snap-btn-accent mt-3 rounded-xl px-4 py-2 text-xs font-semibold transition active:scale-95"
                                >
                                    Buka Kamera
                                </button>
                            @endif
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-3">
                            @foreach ($photos as $photo)
                                <div class="overflow-hidden rounded-xl border transition hover:-translate-y-0.5" style="border-color: var(--card-border);">
                                    <button type="button" wire:click="openLightbox({{ $photo->id }})" class="block aspect-square w-full overflow-hidden bg-slate-100">
                                        <img
                                            src="{{ route('guest.media.thumb', ['slug' => $event->slug, 'mediaItem' => $photo->id]) }}"
                                            alt="Foto {{ $loop->iteration }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover transition duration-300 hover:scale-105"
                                        >
                                    </button>
                                    <div class="flex items-center justify-between px-2.5 py-2">
                                        <span class="snap-muted text-[11px]">
                                            #{{ $loop->remaining + 1 }}
                                        </span>
                                        <a
                                            href="{{ route('guest.media.download', ['slug' => $event->slug, 'mediaItem' => $photo->id]) }}"
                                            class="snap-btn-accent rounded-lg px-2.5 py-1 text-[11px] font-semibold transition active:scale-95"
                                        >
                                            Unduh
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            @if ($lightboxMedia)
                <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4" wire:click.self="closeLightbox">
                    <div class="snap-fade-up relative w-full max-w-md space-y-3">
                        <img
                            src="{{ route('guest.media.view', ['slug' => $event->slug, 'mediaItem' => $lightboxMedia->id]) }}"
                            alt="Preview Foto"
                            class="max-h-[75vh] w-full rounded-2xl object-contain"
                        >
                        <div class="flex items-center justify-between gap-3">
                            <button
                                type="button"
                                wire:click="closeLightbox"
                                class="rounded-xl bg-white/15 px-4 py-2.5 text-xs font-semibold text-white"
                            >
                                Tutup
                            </button>
                            <a
                                href="{{ route('guest.media.download', ['slug' => $event->slug, 'mediaItem' => $lightboxMedia->id]) }}"
                                class="snap-btn-accent rounded-xl px-5 py-2.5 text-xs font-semibold"
                            >
                                Simpan ke Galeri HP
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    @endif
</div>
