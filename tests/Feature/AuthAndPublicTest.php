<?php

namespace Tests\Feature;

use App\Models\Merchandise;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_and_detail_are_accessible_without_login(): void
    {
        $item = Merchandise::factory()->create([
            'id_barang' => 'MRC-101',
            'nama_barang' => 'Kaos Tech Fest',
            'event_terkait' => 'UNPAM Tech Fest 2026',
            'harga' => 115000,
            'stok' => 30,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Kaos Tech Fest')
            ->assertSee('MRC-101')
            ->assertSee('UNPAM Tech Fest 2026');

        $this->get(route('katalog.show', $item))
            ->assertOk()
            ->assertSee('Kaos Tech Fest')
            ->assertSee('Rp 115.000');
    }

    public function test_public_homepage_search_and_event_filter_work(): void
    {
        Merchandise::factory()->create([
            'id_barang' => 'MRC-201',
            'nama_barang' => 'Tumbler Dies Natalis',
            'event_terkait' => 'Dies Natalis UNPAM',
        ]);

        Merchandise::factory()->create([
            'id_barang' => 'MRC-202',
            'nama_barang' => 'Lanyard FILKOM',
            'event_terkait' => 'Expo FILKOM',
        ]);

        $this->get('/?q=Tumbler')
            ->assertOk()
            ->assertSee('Tumbler Dies Natalis')
            ->assertDontSee('Lanyard FILKOM');

        $this->get('/?event=Expo+FILKOM')
            ->assertOk()
            ->assertSee('Lanyard FILKOM')
            ->assertDontSee('Tumbler Dies Natalis');
    }

    public function test_guest_is_redirected_to_login_when_accessing_backend(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/merchandise')->assertRedirect('/login');
        $this->get('/admin/merchandise/create')->assertRedirect('/login');
        $this->get('/admin/merchandise/export-pdf')->assertRedirect('/login');
    }

    public function test_user_can_login_with_username_and_password_and_logout(): void
    {
        $user = User::factory()->create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $this->post('/login', [
            'username' => 'ilhampangestu612@gmail.com',
            'password' => 'admin123',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticated();
    }
}
