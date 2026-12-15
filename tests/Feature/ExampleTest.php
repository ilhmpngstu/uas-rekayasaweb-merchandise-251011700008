<?php

namespace Tests\Feature;

use App\Models\Merchandise;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        Merchandise::factory()->create([
            'id_barang' => 'MRC-901',
            'nama_barang' => 'Sample Merchandise',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Sample Merchandise');
    }
}
