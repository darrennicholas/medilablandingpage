<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class UserCmsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_manajemen_user_menampilkan_daftar_akun_dari_database(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Medilab',
            'email' => 'admin.medilab@example.com',
        ]);
        $other = User::factory()->create([
            'name' => 'superadmin',
            'email' => 'superadmin@medilab.test',
        ]);
        $total = User::query()->count();

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('Manajemen User')
            ->assertSee('Daftar Pengguna')
            ->assertSee($total . ' pengguna')
            ->assertSee('Admin Medilab')
            ->assertSee('admin.medilab@example.com')
            ->assertSee('superadmin')
            ->assertSee('superadmin@medilab.test')
            ->assertSee('Administrator')
            ->assertSee('href="' . route('admin.users') . '"', false);
    }

    public function test_tamu_tidak_bisa_membuka_manajemen_user(): void
    {
        $this->get('/admin/users')->assertRedirect(route('admin.login'));
    }
}
