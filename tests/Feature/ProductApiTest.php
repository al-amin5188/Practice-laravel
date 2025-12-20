<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

use PHPUnit\Framework\Attributes\Test;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    #[Test] 
    public function it_can_create_a_product_through_api(){
        $response = $this->postJson('/api/products', [
            'name' => 'iPhone 15',
            'description' => 'Latest Apple Phone',
            'price' => 999.99
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.name', 'iPhone 15');
        
        $this->assertDatabaseHas('products', ['name' => 'iPhone 15']);
    }
}
