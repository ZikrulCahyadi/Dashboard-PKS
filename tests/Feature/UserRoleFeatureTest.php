<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Route;

class UserRoleFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_viewer_ditolak_mengakses_halaman_admin()
    {
        $viewer = User::factory()->create(['role' => 'viewer']);
        
        $response = $this->actingAs($viewer)->get('/input');
        $response->assertStatus(403);
        
        $response2 = $this->actingAs($viewer)->get('/pengguna');
        $response2->assertStatus(403);
    }

    public function test_admin_bisa_mengakses_halaman_admin()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)->get('/input');
        $response->assertStatus(200);
        
        $response2 = $this->actingAs($admin)->get('/pengguna');
        $response2->assertStatus(200);
    }

    public function test_user_nonaktif_tidak_bisa_login()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
            'is_active' => false,
        ]);

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['email']);
    }

    public function test_register_publik_tidak_ada()
    {
        $this->assertFalse(Route::has('register'));
        
        $response = $this->get('/register');
        $response->assertStatus(404);
    }
}
