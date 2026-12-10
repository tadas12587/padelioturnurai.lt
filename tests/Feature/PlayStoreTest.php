<?php

namespace Tests\Feature;

use App\Models\ScheduleSnapshot;
use App\Models\Setting;
use App\Services\PlayStore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PlayStoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::set('android_app_live', null); // Setting keeps a static cache between tests
    }

    public function test_android_is_not_invited_while_the_store_page_is_missing(): void
    {
        Http::fake(['play.google.com/*' => Http::response('', 404)]);
        ScheduleSnapshot::create(['tournament_external_id' => '900', 'payload' => ['matches' => []]]);

        PlayStore::check();

        $this->assertFalse(PlayStore::isLive());
        $this->get('/grafikas/900')->assertOk()->assertSee('var PLAY_URL = null', false);
    }

    public function test_android_is_invited_once_the_store_page_is_public(): void
    {
        Http::fake(['play.google.com/*' => Http::response('ok')]);
        ScheduleSnapshot::create(['tournament_external_id' => '900', 'payload' => ['matches' => []]]);

        PlayStore::check();

        $this->assertTrue(PlayStore::isLive());
        $this->get('/grafikas/900')->assertOk()->assertSee('lt.padelioturnyrai.app', false);
        $this->get('/privatumas')->assertSee('android-app-bar', false);

        Setting::set('android_app_live', null);
    }
}
