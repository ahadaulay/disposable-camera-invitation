<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class QrCodeController extends Controller
{
    public function __construct(private readonly QrCodeService $qrCodeService) {}

    public function svg(Request $request, Event $event): Response
    {
        $this->authorizeEventAccess($request, $event);

        $svg = $this->qrCodeService->svg($event->guest_url, 500);
        $filename = "qr-{$event->slug}.svg";

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function png(Request $request, Event $event): Response
    {
        $this->authorizeEventAccess($request, $event);

        $png = $this->qrCodeService->png($event->guest_url, 1000);
        $filename = "qr-{$event->slug}.png";

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function authorizeEventAccess(Request $request, Event $event): void
    {
        $user = $request->user();

        if (! $user) {
            abort(403);
        }

        if ($user->isAdmin()) {
            return;
        }

        if ($user->isClient() && $event->client_id === $user->id) {
            return;
        }

        abort(403);
    }
}
