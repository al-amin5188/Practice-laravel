<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_fails_validation_if_email_is_missing()
    {
        $response = $this->postJson('/api/users', [
            'name' => 'Admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(422);
        
        $response->assertJsonFragment([
            'success' => false,
        ])->assertJsonStructure(['message']);
    }
}