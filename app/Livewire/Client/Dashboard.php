<?php

namespace App\Livewire\Client;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.panel')]
#[Title('Dashboard Klien — SnapMomen')]
class Dashboard extends Component
{
    public ?int $selectedEventId = null;

    public function mount(): void
    {
        $first = Auth::user()->events()->latest('event_date')->first();
        $this->selectedEventId = $first?->id;
    }

    public function render()
    {
        $events = Auth::user()
            ->events()
            ->latest('event_date')
            ->get();

        $selectedEvent = $events->firstWhere('id', $this->selectedEventId) ?? $events->first();

        return view('livewire.client.dashboard', [
            'events' => $events,
            'selectedEvent' => $selectedEvent,
        ])->layoutData(['heading' => 'Dashboard Acara']);
    }
}
