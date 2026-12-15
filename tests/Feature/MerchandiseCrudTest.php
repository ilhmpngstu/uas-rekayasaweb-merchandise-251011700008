<?php

namespace Tests\Feature;

use App\Models\Merchandise;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MerchandiseCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'username' => 'admin',
        ]);
    }

    public function test_authenticated_user_can_view_dashboard_index_create_and_show(): void
    {
        $item = Merchandise::factory()->create([
            'id_barang' => 'MRC-301',
            'nama_barang' => 'Topi Seminar SI',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Merchandise');

        $this->actingAs($this->admin)
            ->get(route('merchandise.index'))
            ->assertOk()
            ->assertSee('Topi Seminar SI')
            ->assertSee('MRC-301');

        $this->actingAs($this->admin)
            ->get(route('merchandise.create'))
            ->assertOk()
            ->assertSee('Form Tambah Merchandise Event');

        $this->actingAs($this->admin)
            ->get(route('merchandise.show', $item))
            ->assertOk()
            ->assertSee('Topi Seminar SI');
    }

    public function test_store_validates_required_fields(): void
    {
        $this->actingAs($this->admin)
            ->post(route('merchandise.store'), [])
            ->assertSessionHasErrors([
                'id_barang',
                'gambar',
                'nama_barang',
                'event_terkait',
                'harga',
                'stok',
            ]);
    }

    public function test_authenticated_user_can_create_update_and_delete_merchandise(): void
    {
        Storage::fake('public');

        $image = UploadedFile::fake()->image('jaket.png', 400, 400);

        $createResponse = $this->actingAs($this->admin)->post(route('merchandise.store'), [
            'id_barang' => 'MRC-501',
            'nama_barang' => 'Jaket Varsity Event',
            'event_terkait' => 'UNPAM Tech Fest 2026',
            'kategori' => 'Apparel',
            'harga' => 210000,
            'stok' => 25,
            'deskripsi' => 'Jaket edisi khusus panitia dan peserta.',
            'gambar' => $image,
        ]);

        $createResponse->assertRedirect(route('merchandise.index'));
        $createResponse->assertSessionHas('success');

        $merchandise = Merchandise::where('id_barang', 'MRC-501')->firstOrFail();
        $oldImagePath = $merchandise->gambar;
        Storage::disk('public')->assertExists($oldImagePath);

        $this->actingAs($this->admin)
            ->get(route('merchandise.edit', $merchandise))
            ->assertOk()
            ->assertSee('Jaket Varsity Event');

        $newImage = UploadedFile::fake()->image('jaket-baru.jpg', 400, 400);

        $updateResponse = $this->actingAs($this->admin)->put(route('merchandise.update', $merchandise), [
            'id_barang' => 'MRC-501',
            'nama_barang' => 'Jaket Varsity Updated',
            'event_terkait' => 'UNPAM Tech Fest 2026',
            'kategori' => 'Apparel',
            'harga' => 225000,
            'stok' => 18,
            'deskripsi' => 'Deskripsi baru',
            'gambar' => $newImage,
        ]);

        $updateResponse->assertRedirect(route('merchandise.index'));
        $merchandise->refresh();

        $this->assertSame('Jaket Varsity Updated', $merchandise->nama_barang);
        $this->assertSame(225000, $merchandise->harga);
        $this->assertSame(18, $merchandise->stok);
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($merchandise->gambar);

        $storedPath = $merchandise->gambar;

        $deleteResponse = $this->actingAs($this->admin)->delete(route('merchandise.destroy', $merchandise));
        $deleteResponse->assertRedirect(route('merchandise.index'));

        $this->assertDatabaseMissing('merchandises', ['id' => $merchandise->id]);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_authenticated_user_can_export_pdf_report(): void
    {
        Merchandise::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('merchandise.export-pdf'));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }
}
