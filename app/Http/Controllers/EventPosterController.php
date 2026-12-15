<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventPosterController extends Controller
{
    public function __construct(private readonly QrCodeService $qrCodeService) {}

    public function show(Request $request, Event $event): View
    {
        $user = $request->user();

        if (! $user || (! $user->isAdmin() && ! ($user->isClient() && $event->client_id === $user->id))) {
            abort(403, 'Anda tidak memiliki akses ke poster acara ini.');
        }

        $themes = config('snapmomen.themes', []);
        $theme = $themes[$event->theme] ?? reset($themes);

        $size = in_array($request->query('size'), ['a4', 'a5', 'a3'], true)
            ? $request->query('size')
            : 'a4';

        $qrSvg = $this->qrCodeService->svg($event->guest_url, 340);
        $qrPngDataUri = 'data:image/png;base64,'.base64_encode($this->qrCodeService->png($event->guest_url, 720));

        return view('panel.event-poster', [
            'event' => $event,
            'theme' => $theme,
            'size' => $size,
            'qrSvg' => $qrSvg,
            'qrPngDataUri' => $qrPngDataUri,
        ]);
    }
}
