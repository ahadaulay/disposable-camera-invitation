<div class="space-y-6">
    @if (! $selectedEvent)
        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-8 text-center">
            <h2 class="text-base font-bold text-slate-900">Belum Ada Acara Terhubung</h2>
            <p class="mt-1 text-sm text-slate-500">Hubungi Admin SnapMomen untuk menghubungkan acara Anda ke akun ini.</p>
        </div>
    @else
        @if ($events->count() > 1)
            <div class="flex items-center justify-between rounded-2xl border border-[#E2E8F0] bg-white p-4">
                <span class="text-sm font-semibold text-slate-700">Pilih Acara:</span>
                <select wire:model.live="selectedEventId" class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2 text-sm text-slate-900">
                    @foreach ($events as $item)
                        <option value="{{ $item->id }}">{{ $item->couple_names }} — {{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <livewire:panel.event-recap-panel :event="$selectedEvent" :is-admin="false" :key="'client-recap-'.$selectedEvent->id" />
    @endif
</div>
