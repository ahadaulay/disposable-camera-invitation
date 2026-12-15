<?php

namespace App\Services;

use App\Models\Event;
use App\Models\GuestSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class GuestSessionService
{
    public const COOKIE_LIFETIME_MINUTES = 60 * 24 * 30; // 30 hari

    public function cookieName(Event $event): string
    {
        return 'snapmomen_device_'.$event->id;
    }

    public function resolveFromRequest(Request $request, Event $event): ?GuestSession
    {
        $candidates = array_filter([
            $request->cookie($this->cookieName($event)),
            $request->header('X-Device-Token'),
            $request->input('device_token'),
        ]);

        foreach ($candidates as $token) {
            if (! is_string($token) || ! Str::isUuid($token)) {
                continue;
            }

            $session = GuestSession::query()
                ->where('event_id', $event->id)
                ->where('device_token', $token)
                ->first();

            if ($session) {
                return $session;
            }
        }

        return null;
    }

    public function resolveByToken(Event $event, ?string $token): ?GuestSession
    {
        if (! $token || ! Str::isUuid($token)) {
            return null;
        }

        return GuestSession::query()
            ->where('event_id', $event->id)
            ->where('device_token', $token)
            ->first();
    }

    public function createOrRestore(
        Event $event,
        string $guestName,
        ?string $preferredToken = null,
        ?string $userAgent = null,
    ): GuestSession {
        if ($preferredToken && Str::isUuid($preferredToken)) {
            $existing = $this->resolveByToken($event, $preferredToken);
            if ($existing) {
                $this->queueCookie($event, $existing->device_token);

                return $existing;
            }
        }

        $token = (string) Str::uuid();

        $session = GuestSession::create([
            'event_id' => $event->id,
            'device_token' => $token,
            'guest_name' => trim($guestName),
            'has_recorded_video' => false,
            'photos_taken' => 0,
            'user_agent' => $userAgent ? Str::limit($userAgent, 500, '') : null,
        ]);

        $this->queueCookie($event, $session->device_token);

        return $session;
    }

    public function queueCookie(Event $event, string $deviceToken): void
    {
        Cookie::queue(
            Cookie::make(
                name: $this->cookieName($event),
                value: $deviceToken,
                minutes: self::COOKIE_LIFETIME_MINUTES,
                path: '/',
                secure: request()->isSecure(),
                httpOnly: true,
                sameSite: 'lax',
            )
        );
    }
}
