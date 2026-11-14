<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->withoutExceptionHandling()->get('/');

        $response->assertRedirect(route('auth.login.index'));

        $this->get($response->headers->get('Location'))
        ->assertOk();
    }
}
