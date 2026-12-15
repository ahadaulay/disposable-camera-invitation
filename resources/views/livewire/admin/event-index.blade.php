<div class="space-y-6">
    @if (session('status'))
        <div class="flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    @if (session('created_client_credentials'))
        @php($cred = session('created_client_credentials'))
        <div
            x-data="{ copiedEmail: false, copiedPass: false, copiedLink: false, copiedAll: false }"
            class="rounded-2xl border border-slate-300 bg-white p-5 shadow-sm"
        >
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                        Acara & Akun Klien Dibuat
                    </span>
                    <h2 class="mt-2 text-base font-bold text-slate-900">
                        {{ $cred['couple_names'] }} — {{ $cred['event_name'] }}
                    </h2>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Salin kredensial login di bawah ini untuk diserahkan kepada pemilik acara (kata sandi hanya tampil sekali).
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button
                        type="button"
                        @click="navigator.clipboard.writeText('Email: {{ $cred['email'] }}\nPassword: {{ $cred['password'] }}\nLink Acara: {{ $cred['guest_url'] }}'); copiedAll = true; setTimeout(() => copiedAll = false, 2000)"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-slate-800"
                    >
                        <span x-text="copiedAll ? 'Semua Tersalin!' : 'Salin Semua Info'"></span>
                    </button>
                    <button
                        type="button"
                        wire:click="openQrModal({{ $cred['event_id'] }})"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Lihat QR Code
                    </button>
                </div>
            </div>

            <div class="mt-4 grid gap-3 sm:grid-cols-3">
                <div class="flex items-center justify-between rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5">
                    <div class="min-w-0">
                        <p class="text-[11px] font-medium uppercase text-slate-400">Email Klien</p>
                        <p class="truncate text-sm font-semibold text-slate-800">{{ $cred['email'] }}</p>
                    </div>
                    <button
                        type="button"
                        @click="navigator.clipboard.writeText('{{ $cred['email'] }}'); copiedEmail = true; setTimeout(() => copiedEmail = false, 2000)"
                        class="ml-2 shrink-0 rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100"
                        x-text="copiedEmail ? 'Tersalin' : 'Salin'"
                    ></button>
                </div>

                <div class="flex items-center justify-between rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5">
                    <div class="min-w-0">
                        <p class="text-[11px] font-medium uppercase text-slate-400">Password Acak</p>
                        <p class="truncate font-mono text-sm font-semibold text-slate-800">{{ $cred['password'] }}</p>
                    </div>
                    <button
                        type="button"
                        @click="navigator.clipboard.writeText('{{ $cred['password'] }}'); copiedPass = true; setTimeout(() => copiedPass = false, 2000)"
                        class="ml-2 shrink-0 rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100"
                        x-text="copiedPass ? 'Tersalin' : 'Salin'"
                    ></button>
                </div>

                <div class="flex items-center justify-between rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5">
                    <div class="min-w-0">
                        <p class="text-[11px] font-medium uppercase text-slate-400">Link Tamu</p>
                        <p class="truncate text-sm font-medium text-slate-700">{{ $cred['guest_url'] }}</p>
                    </div>
                    <button
                        type="button"
                        @click="navigator.clipboard.writeText('{{ $cred['guest_url'] }}'); copiedLink = true; setTimeout(() => copiedLink = false, 2000)"
                        class="ml-2 shrink-0 rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100"
                        x-text="copiedLink ? 'Tersalin' : 'Salin'"
                    ></button>
                </div>
            </div>
        </div>
    @endif

    <!-- Stats Row -->
    <div wire:poll.5s class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Total Acara</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['total_events'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Acara Aktif</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">{{ $stats['active_events'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Akun Klien</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['total_clients'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Media Terkumpul</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['total_media'] }}</p>
        </div>
    </div>

    <!-- Filter & CTA Bar -->
    <div class="flex flex-col gap-3 rounded-2xl border border-[#E2E8F0] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative flex-1 sm:max-w-xs">
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama acara, pengantin, atau slug..."
                    class="w-full rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-sm text-slate-900 outline-none transition focus:border-slate-900 focus:bg-white"
                >
            </div>
            <select
                wire:model.live="status"
                class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-sm text-slate-700 outline-none focus:border-slate-900"
            >
                <option value="all">Semua Status</option>
                <option value="active">Aktif</option>
                <option value="inactive">Nonaktif</option>
            </select>
        </div>

        <a
            href="{{ route('admin.events.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Acara Baru
        </a>
    </div>

    <!-- Events Table / List -->
    <div class="overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white">
        @if ($events->isEmpty())
            <div class="px-6 py-14 text-center">
                <p class="text-base font-semibold text-slate-900">Belum ada acara</p>
                <p class="mt-1 text-sm text-slate-500">Buat acara pertama untuk menghasilkan link tamu, QR Code, dan akun Klien otomatis.</p>
                <a
                    href="{{ route('admin.events.create') }}"
                    class="mt-4 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
                >
                    + Buat Acara Pertama
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#E2E8F0] text-left text-sm">
                    <thead class="bg-[#F8FAFC] text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Acara & Pengantin</th>
                            <th class="px-4 py-3.5">Pengaturan</th>
                            <th class="px-4 py-3.5">Akun Klien</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @foreach ($events as $event)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3.5">
                                        @if ($event->cover_photo_url)
                                            <img
                                                src="{{ $event->cover_photo_url }}"
                                                alt="{{ $event->couple_names }}"
                                                class="h-12 w-12 shrink-0 rounded-xl object-cover border border-[#E2E8F0]"
                                            >
                                        @else
                                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-[#E2E8F0] bg-slate-100 text-xs font-bold text-slate-500">
                                                {{ strtoupper(substr($event->couple_names, 0, 2)) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-900">{{ $event->couple_names }}</p>
                                            <p class="text-xs text-slate-500">{{ $event->name }} • {{ $event->event_date?->translatedFormat('d M Y') }}</p>
                                            <div class="mt-1 flex flex-wrap items-center gap-2 text-xs">
                                                <a
                                                    href="{{ $event->guest_url }}"
                                                    target="_blank"
                                                    class="font-medium text-slate-600 underline decoration-slate-300 hover:text-slate-900"
                                                >
                                                    /e/{{ $event->slug }}
                                                </a>
                                                <span class="text-slate-300">•</span>
                                                <span class="text-slate-500">{{ $event->guest_sessions_count }} tamu • {{ $event->videos_count }} video • {{ $event->photos_count }} foto</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-4">
                                    <div class="space-y-1 text-xs text-slate-600">
                                        <p class="font-medium text-slate-800">{{ $themes[$event->theme]['label'] ?? $event->theme }}</p>
                                        <p>Kuota: <span class="font-semibold">{{ $event->max_photos }}</span> foto/tamu</p>
                                        <p>Video Ucapan: <span class="font-semibold">{{ $event->enable_greeting_video ? 'Aktif' : 'Nonaktif' }}</span></p>
                                    </div>
                                </td>

                                <td class="px-4 py-4">
                                    @if ($event->client)
                                        <p class="text-xs font-medium text-slate-800">{{ $event->client->email }}</p>
                                    @else
                                        <p class="text-xs italic text-slate-400">Belum ada akun</p>
                                    @endif
                                    <button
                                        type="button"
                                        wire:click="resetClientPassword({{ $event->id }})"
                                        class="mt-1.5 inline-flex items-center rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-100"
                                    >
                                        {{ $event->client ? 'Reset Password Klien' : 'Buat Akun Klien' }}
                                    </button>
                                </td>

                                <td class="px-4 py-4">
                                    <button
                                        type="button"
                                        wire:click="toggleActive({{ $event->id }})"
                                        class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold transition {{ $event->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
                                    >
                                        <span class="h-1.5 w-1.5 rounded-full {{ $event->is_active ? 'bg-emerald-600' : 'bg-slate-400' }}"></span>
                                        {{ $event->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </td>

                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        <a
                                            href="{{ route('admin.events.recap', $event) }}"
                                            class="rounded-lg bg-slate-900 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-slate-800"
                                        >
                                            Rekap
                                        </a>
                                        <a
                                            href="{{ route('panel.events.export-zip', $event) }}"
                                            class="rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100"
                                        >
                                            ZIP
                                        </a>
                                        <a
                                            href="{{ route('panel.events.poster', $event) }}"
                                            target="_blank"
                                            class="rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100"
                                        >
                                            Poster
                                        </a>
                                        <button
                                            type="button"
                                            wire:click="openQrModal({{ $event->id }})"
                                            class="rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100"
                                        >
                                            QR Code
                                        </button>
                                        <a
                                            href="{{ route('admin.events.edit', $event) }}"
                                            class="rounded-lg border border-[#E2E8F0] bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100"
                                        >
                                            Edit
                                        </a>
                                        <button
                                            type="button"
                                            wire:click="confirmDelete({{ $event->id }})"
                                            class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-100"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($events->hasPages())
                <div class="border-t border-[#E2E8F0] px-5 py-3">
                    {{ $events->links() }}
                </div>
            @endif
        @endif
    </div>

    <!-- Modal QR Code -->
    @if ($qrEvent && $qrSvg)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div x-data="{ copiedUrl: false }" class="w-full max-w-md rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-xl">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">QR Code Acara</h3>
                        <p class="text-xs text-slate-500">{{ $qrEvent->couple_names }} — {{ $qrEvent->name }}</p>
                    </div>
                    <button wire:click="closeQrModal" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="mt-5 flex justify-center rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-6">
                    <div class="rounded-xl bg-white p-3 shadow-xs">
                        {!! $qrSvg !!}
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2">
                    <span class="truncate text-xs font-medium text-slate-600">{{ $qrEvent->guest_url }}</span>
                    <button
                        type="button"
                        @click="navigator.clipboard.writeText('{{ $qrEvent->guest_url }}'); copiedUrl = true; setTimeout(() => copiedUrl = false, 2000)"
                        class="ml-2 shrink-0 rounded-lg bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 border border-[#E2E8F0] hover:bg-slate-100"
                        x-text="copiedUrl ? 'Tersalin!' : 'Salin Link'"
                    ></button>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3">
                    <a
                        href="{{ route('events.qr.svg', $qrEvent) }}"
                        class="flex items-center justify-center rounded-xl border border-[#E2E8F0] bg-white px-4 py-2.5 text-sm font-semibold text-slate-800 hover:bg-slate-50"
                    >
                        Unduh SVG
                    </a>
                    <a
                        href="{{ route('events.qr.png', $qrEvent) }}"
                        class="flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800"
                    >
                        Unduh PNG
                    </a>
                </div>

                <a
                    href="{{ route('panel.events.poster', $qrEvent) }}"
                    target="_blank"
                    class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border border-slate-900 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-900 hover:bg-slate-100"
                >
                    Buka Poster Siap Cetak (A4 / A5 / A3)
                </a>
            </div>
        </div>
    @endif

    <!-- Modal Reset / Salin Kredensial Klien -->
    @if ($clientCredentialsModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div x-data="{ copied: false }" class="w-full max-w-md rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-xl">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Akun Login Klien</h3>
                        <p class="text-xs text-slate-500">{{ $clientCredentialsModal['couple_names'] }} — {{ $clientCredentialsModal['event_name'] }}</p>
                    </div>
                    <button wire:click="closeClientCredentialsModal" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="mt-4 space-y-3">
                    <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
                        <p class="text-[11px] font-medium uppercase text-slate-400">Email Klien</p>
                        <p class="text-sm font-semibold text-slate-900">{{ $clientCredentialsModal['email'] }}</p>
                    </div>
                    <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
                        <p class="text-[11px] font-medium uppercase text-slate-400">Password Baru</p>
                        <p class="font-mono text-sm font-semibold text-slate-900">{{ $clientCredentialsModal['password'] }}</p>
                    </div>
                </div>

                <div class="mt-5 flex gap-3">
                    <button
                        type="button"
                        @click="navigator.clipboard.writeText('Email: {{ $clientCredentialsModal['email'] }}\nPassword: {{ $clientCredentialsModal['password'] }}'); copied = true; setTimeout(() => copied = false, 2000)"
                        class="flex-1 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800"
                        x-text="copied ? 'Kredensial Tersalin!' : 'Salin Akun (1 Klik)'"
                    ></button>
                    <button
                        type="button"
                        wire:click="closeClientCredentialsModal"
                        class="rounded-xl border border-[#E2E8F0] bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Konfirmasi Hapus -->
    @if ($confirmDeleteEventId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-sm rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-xl">
                <h3 class="text-base font-bold text-slate-900">Hapus Acara?</h3>
                <p class="mt-2 text-sm text-slate-600">Acara beserta data terkait akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.</p>
                <div class="mt-5 flex justify-end gap-2">
                    <button
                        type="button"
                        wire:click="cancelDelete"
                        class="rounded-xl border border-[#E2E8F0] bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        wire:click="deleteEvent"
                        class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700"
                    >
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
