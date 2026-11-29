<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_page_is_public_and_links_to_login_and_booking(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertViewIs('landing');
        $response->assertSee('FNN Studio');
        $response->assertSee(route('login'), false);
        $response->assertSee(route('order.create'), false);
    }
}
