<?php

namespace App\Livewire\Admin;

use App\Models\Event;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.panel')]
class EventRecap extends Component
{
    public Event $event;

    public function mount(Event $event): void
    {
        $this->event = $event;
    }

    public function render()
    {
        return view('livewire.admin.event-recap')
            ->layoutData(['heading' => "Rekap Acara — {$this->event->couple_names}"])
            ->title("Rekap {$this->event->couple_names} — SnapMomen");
    }
}
