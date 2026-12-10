<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;

/**
 * Is the Android app public on Google Play yet? Until it is, its store page is
 * a 404, so the site must not send anyone there. The scheduler checks until the
 * page answers; after that the site invites Android visitors on its own.
 */
class PlayStore
{
    public const URL = 'https://play.google.com/store/apps/details?id=lt.padelioturnyrai.app';

    private const KEY = 'android_app_live';

    public static function isLive(): bool
    {
        try {
            return Setting::get(self::KEY) === '1';
        } catch (\Throwable) {
            return false;
        }
    }

    public static function check(): void
    {
        if (! self::isLive() && Http::timeout(15)->get(self::URL)->ok()) {
            Setting::set(self::KEY, '1');
        }
    }
}
