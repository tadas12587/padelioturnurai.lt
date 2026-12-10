<?php

namespace Tests\Feature;

use App\Models\ScheduleSnapshot;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnerLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_schedule_links_to_the_lithuanian_shop(): void
    {
        ScheduleSnapshot::create(['tournament_external_id' => '900', 'payload' => ['matches' => []]]);

        $this->get('/grafikas/900')->assertOk()
            ->assertSee('https://finalset.lt/?utm_source=padelioturnyrai', false)
            ->assertDontSee('finalset.eu', false);
        $this->get('/privatumas')->assertSee('https://finalset.lt/', false)->assertSee('pagrindinio partnerio');
        $this->get('/en/privatumas')->assertSee('https://finalset.eu/en/', false);
    }
}
