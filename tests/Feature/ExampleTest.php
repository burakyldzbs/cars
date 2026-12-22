<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_health_endpoint_returns_healthy_status(): void
    {
        $response = $this->get('/health');

        $response->assertStatus(200);

        $response->assertJson([
            'success' => true,
            'status' => 'healthy',
            'database' => 'connected',
        ]);
    }
}