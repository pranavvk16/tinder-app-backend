<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PingApiTest extends TestCase
{
    /**
     * Test the /api/ping endpoint returns an 'ok' status.
     */
    public function test_ping_endpoint_returns_ok_status(): void
    {
        $response = $this->getJson('/api/ping');

        $response->assertStatus(200)
                 ->assertJson(['status' => 'ok']);
    }
}
