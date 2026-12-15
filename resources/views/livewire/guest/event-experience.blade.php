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
            <div class="mx-auto flex max-w-md items-center justify-between px-4 py-3">
                <div class="min-w-0">
                    <p class="truncate text-xs font-semibold uppercase tracking-wider" style="color: var(--accent-color);">
                        {{ $event->couple_names }}
                    </p>
                    <p class="truncate text-sm font-bold" style="color: var(--text-primary);">
                        Halo, {{ $guestSession->guest_name }}
                    </p>
                </div>

                <div class="flex items-center gap-1.5 rounded-xl p-1" style="background-color: var(--bg-primary);">
                    <button
                        type="button"
                        wire:click="setStage('camera')"
                        class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $stage === 'camera' ? 'snap-btn-accent shadow-xs' : 'snap-muted' }}"
                    >
                        Kamera
                    </button>
                    <button
                        type="button"
                        wire:click="setStage('gallery')"
                        class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $stage === 'gallery' ? 'snap-btn-accent shadow-xs' : 'snap-muted' }}"
                    >
                        Hasil Fotoku ({{ $photos->count() }})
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
                class="relative mx-auto max-w-md px-4 py-6"
            >
                <div class="snap-card snap-fade-up overflow-hidden p-5">
                    <div class="text-center">
                        <span class="snap-badge-accent inline-block rounded-full px-3 py-1 text-[11px] font-semibold uppercase tracking-wider">
                            Video Ucapan (Maks 30 Detik)
                        </span>
                        <h2 class="snap-heading mt-2 text-lg font-bold">
                            Halo {{ $guestSession->guest_name }}, ayo buat ucapan singkat untuk {{ $event->couple_names }}!
                        </h2>
                    </div>

                    <div class="relative mt-4 aspect-[3/4] w-full overflow-hidden rounded-2xl bg-slate-950">
                        <!-- Live Preview -->
                        <video
                            x-ref="liveVideo"
                            x-show="!previewUrl"
                            playsinline
                            muted
                            autoplay
                            class="h-full w-full -scale-x-100 object-cover"
                        ></video>

                        <!-- Recorded Preview -->
                        <video
                            x-ref="previewVideo"
                            x-show="previewUrl"
                            x-bind:src="previewUrl"
                            playsinline
                            controls
                            class="h-full w-full object-cover"
                            style="display: none;"
                        ></video>

                        <!-- Countdown Badge -->
                        <div
                            x-show="recording"
                            class="absolute left-1/2 top-4 flex -translate-x-1/2 items-center gap-2 rounded-full bg-rose-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-md"
                            style="display: none;"
                        >
                            <span class="h-2 w-2 animate-pulse rounded-full bg-white"></span>
                            <span x-text="'Merekam • ' + remainingSeconds + 'd'"></span>
                        </div>

                        <!-- Celebration Overlay -->
                        <div
                            x-show="showCelebration"
                            x-transition.opacity
                            class="absolute inset-0 flex flex-col items-center justify-center bg-emerald-600/95 text-white"
                            style="display: none;"
                        >
                            <div class="relative flex flex-col items-center snap-celebrate-pop">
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

                        <!-- Camera Error / Fallback Overlay -->
                        <div
                            x-show="cameraError && !previewUrl"
                            class="absolute inset-0 flex flex-col items-center justify-center bg-slate-900/95 p-6 text-center text-white"
                            style="display: none;"
                        >
                            <p class="text-sm leading-relaxed text-slate-200" x-text="cameraError"></p>
                            <label class="snap-btn-accent mt-4 cursor-pointer rounded-xl px-4 py-2.5 text-xs font-semibold">
                                Rekam Pakai Kamera HP
                                <input type="file" accept="video/*" capture="user" @change="handleNativeFallback" class="hidden">
                            </label>
                        </div>
                    </div>

                    <p x-show="uploadError" x-text="uploadError" class="mt-3 text-center text-xs font-medium text-rose-500" style="display: none;"></p>

                    <div class="mt-5 space-y-2.5">
                        <template x-if="!previewUrl">
                            <div>
                                <button
                                    type="button"
                                    x-show="!recording && !cameraError"
                                    @click="startRecording()"
                                    class="snap-btn-accent w-full rounded-xl py-3.5 text-sm font-semibold transition active:scale-[0.98]"
                                >
                                    Mulai Rekam Ucapan
                                </button>
                                <button
                                    type="button"
                                    x-show="recording"
                                    @click="stopRecording()"
                                    class="w-full rounded-xl bg-rose-600 py-3.5 text-sm font-semibold text-white transition hover:bg-rose-700 active:scale-[0.98]"
                                    style="display: none;"
                                >
                                    Selesai Merekam
                                </button>
                            </div>
                        </template>

                        <template x-if="previewUrl">
                            <div class="grid grid-cols-2 gap-3">
                                <button
                                    type="button"
                                    @click="retake()"
                                    :disabled="uploading"
                                    class="rounded-xl border py-3 text-sm font-semibold transition active:scale-[0.98] disabled:opacity-50"
                                    style="border-color: var(--card-border); color: var(--text-primary);"
                                >
                                    Ulangi
                                </button>
                                <button
                                    type="button"
                                    @click="uploadVideo()"
                                    :disabled="uploading"
                                    class="snap-btn-accent rounded-xl py-3 text-sm font-semibold transition active:scale-[0.98] disabled:opacity-60"
                                >
                                    <span x-show="!uploading">Kirim &amp; Lanjut</span>
                                    <span x-show="uploading" style="display: none;">Mengirim...</span>
                                </button>
                            </div>
                        </template>

                        <button
                            type="button"
                            wire:click="skipVideo"
                            class="snap-muted w-full py-2 text-xs font-medium underline opacity-75 hover:opacity-100"
                        >
                            Lewati &amp; Langsung ke Kamera Foto
                        </button>
                    </div>
                </div>
            </div>
        @elseif ($stage === 'camera')
            <!-- Tahap 2: Kamera Disposable Layar Penuh -->
            <div
                wire:key="guest-camera-{{ $guestSession->id }}"
                wire:ignore
                x-data="snapmomenPhotoCamera({
                    uploadUrl: '{{ route('guest.media.photos', ['slug' => $event->slug]) }}',
                    csrfToken: '{{ csrf_token() }}',
                    deviceToken: '{{ $deviceToken }}',
                    maxPhotos: {{ $event->max_photos }},
                    initialTaken: {{ $guestSession->photos_taken }},
                    eventId: {{ $event->id }}
                })"
                class="mx-auto flex min-h-[calc(100vh-61px)] max-w-md flex-col justify-between bg-slate-950 p-4 text-white"
            >
                <!-- Status Bar Kamera -->
                <div class="flex items-center justify-between gap-2">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3.5 py-1.5 text-xs font-bold backdrop-blur-md">
                        <span class="h-2 w-2 rounded-full" :class="remaining > 0 ? 'bg-emerald-400' : 'bg-rose-400'"></span>
                        <span x-text="'Sisa ' + remaining + ' / ' + maxPhotos + ' Foto'"></span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span
                            x-show="justSaved && pendingCount === 0"
                            x-transition.opacity
                            class="rounded-full bg-emerald-500/25 px-3 py-1 text-[11px] font-semibold text-emerald-300"
                            style="display: none;"
                        >
                            Tersimpan!
                        </span>

                        <span
                            x-show="pendingCount > 0"
                            class="rounded-full bg-amber-500/20 px-3 py-1 text-[11px] font-semibold text-amber-300"
                            style="display: none;"
                            x-text="'Mengunggah ' + pendingCount + '...'"
                        ></span>

                        <button
                            type="button"
                            x-show="remaining > 0 && cameraReady"
                            @click="switchCamera()"
                            class="rounded-full bg-white/15 p-2.5 text-white backdrop-blur-md transition hover:bg-white/25 active:scale-95"
                            title="Ganti Kamera"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Viewfinder / Quota Exhausted -->
                <div class="relative my-4 flex-1 overflow-hidden rounded-3xl bg-slate-900">
                    <template x-if="remaining > 0">
                        <div class="relative h-full min-h-[420px] w-full">
                            <video
                                x-ref="cameraVideo"
                                playsinline
                                muted
                                autoplay
                                class="h-full w-full object-cover"
                                :class="facingMode === 'user' ? '-scale-x-100' : ''"
                            ></video>

                            <!-- Flash Animation -->
                            <div
                                x-show="flashActive"
                                x-transition.opacity.duration.150ms
                                class="pointer-events-none absolute inset-0 bg-white"
                                style="display: none;"
                            ></div>

                            <!-- Fallback Overlay jika WebRTC dibatasi -->
                            <div
                                x-show="cameraError"
                                class="absolute inset-0 flex flex-col items-center justify-center bg-slate-900/95 p-6 text-center"
                                style="display: none;"
                            >
                                <p class="text-sm text-slate-200" x-text="cameraError"></p>
                                <label class="snap-btn-accent mt-4 cursor-pointer rounded-xl px-5 py-3 text-sm font-semibold">
                                    Ambil Foto (Kamera HP)
                                    <input type="file" accept="image/*" capture="environment" @change="handleNativePhoto" class="hidden">
                                </label>
                            </div>
                        </div>
                    </template>

                    <template x-if="remaining <= 0">
                        <div class="snap-celebrate-pop flex h-full min-h-[420px] flex-col items-center justify-center p-6 text-center">
                            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-300">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <h2 class="mt-4 text-xl font-bold">Kuota Foto Terpenuhi!</h2>
                            <p class="mt-2 text-sm text-slate-300">
                                Terima kasih {{ $guestSession->guest_name }} telah mengabadikan momen indah untuk {{ $event->couple_names }}.
                            </p>
                            <button
                                type="button"
                                wire:click="setStage('gallery')"
                                class="snap-btn-accent mt-6 rounded-xl px-6 py-3 text-sm font-semibold transition active:scale-[0.98]"
                            >
                                Lihat &amp; Unduh Hasil Fotoku
                            </button>
                        </div>
                    </template>
                </div>

                <!-- Error Retry Bar -->
                <div
                    x-show="failedItems.length > 0"
                    class="mb-3 flex items-center justify-between rounded-xl bg-rose-500/20 px-4 py-2.5 text-xs text-rose-200"
                    style="display: none;"
                >
                    <span x-text="failedItems.length + ' foto gagal terkirim.'"></span>
                    <button type="button" @click="retryFailed()" class="rounded-lg bg-rose-600 px-3 py-1 font-semibold text-white">
                        Coba Ulang
                    </button>
                </div>

                <!-- Analog Shutter Bar -->
                <div class="flex items-center justify-between px-4 pb-3 pt-1">
                    <button
                        type="button"
                        wire:click="setStage('gallery')"
                        class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/25 bg-white/10 text-xs font-semibold text-white transition active:scale-95"
                        title="Hasil Fotoku"
                    >
                        Galeri
                    </button>

                    <button
                        type="button"
                        @click="capturePhoto()"
                        :disabled="remaining <= 0 || !cameraReady"
                        class="flex h-20 w-20 items-center justify-center rounded-full border-4 border-white p-1.5 transition active:scale-90 disabled:cursor-not-allowed disabled:opacity-40"
                        title="Ambil Foto"
                    >
                        <span class="h-full w-full rounded-full bg-white shadow-inner"></span>
                    </button>

                    <label class="flex h-12 w-12 cursor-pointer items-center justify-center rounded-2xl border border-white/25 bg-white/10 text-[11px] font-semibold text-white transition active:scale-95" title="Kamera Native">
                        HP
                        <input type="file" accept="image/*" capture="environment" @change="handleNativePhoto" class="hidden" :disabled="remaining <= 0">
                    </label>
                </div>
            </div>
        @else
            <!-- Tahap 3: Galeri Pribadi (Hasil Fotoku) -->
            <div class="relative mx-auto max-w-md space-y-5 px-4 py-6">
                <x-guest.theme-ornament :theme-key="$event->theme" />

                @if ($remainingPhotos <= 0)
                    <div class="snap-card snap-fade-up relative z-10 p-4 text-center">
                        <p class="text-sm font-bold">Terima kasih, {{ $guestSession->guest_name }}!</p>
                        <p class="snap-muted mt-1 text-xs">
                            Seluruh kuota {{ $event->max_photos }} jepretan Anda untuk {{ $event->couple_names }} telah terpakai.
                        </p>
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
