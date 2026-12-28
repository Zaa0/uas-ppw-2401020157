<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AksesDokumenTest extends TestCase
{
    use RefreshDatabase;

    private function akun(string $role): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => $role.'@example.test',
            'password' => Hash::make('password-uji'),
            'role' => $role,
        ]);
    }

    private function kategori(): Kategori
    {
        return Kategori::create(['nama' => 'Akademik']);
    }

    public function test_tamu_dialihkan_ke_login(): void
    {
        $this->get('/dokumen')->assertRedirect('/login');
    }

    public function test_pembaca_dapat_melihat_daftar(): void
    {
        $this->actingAs($this->akun('pembaca'))
            ->get('/dokumen')->assertOk();
    }

    public function test_pembaca_dilarang_membuka_form_tulis(): void
    {
        $this->actingAs($this->akun('pembaca'))
            ->get('/dokumen/create')->assertForbidden();
    }

    public function test_admin_dapat_membuka_form_dan_menyimpan_dokumen(): void
    {
        $this->actingAs($this->akun('admin'));
        $kategori = $this->kategori();

        $this->get('/dokumen/create')->assertOk();
        $this->post('/dokumen', [
            'nomor' => 'DK003',
            'judul' => 'SOP Peminjaman',
            'kategori_id' => $kategori->id,
        ])->assertRedirect('/dokumen');

        $this->assertDatabaseHas('dokumens', ['nomor' => 'DK003']);
    }

    public function test_form_edit_memakai_update_dan_bukan_store(): void
    {
        $this->actingAs($this->akun('admin'));
        $kategori = $this->kategori();
        $dokumen = \App\Models\Dokumen::create([
            'nomor' => 'DK003',
            'judul' => 'SOP Peminjaman',
            'kategori_id' => $kategori->id,
        ]);

        $this->get('/dokumen/'.$dokumen->id.'/edit')
            ->assertOk()
            ->assertSee('Ubah Dokumen')
            ->assertSee('method="POST"', false)
            ->assertSee('name="_method" value="PUT"', false);

        $this->put('/dokumen/'.$dokumen->id, [
            'nomor' => 'DK003',
            'judul' => 'SOP Peminjaman Revisi',
            'kategori_id' => $kategori->id,
        ])->assertRedirect('/dokumen');

        $this->assertDatabaseHas('dokumens', [
            'id' => $dokumen->id,
            'judul' => 'SOP Peminjaman Revisi',
        ]);
    }

    public function test_nomor_dokumen_duplikat_ditolak(): void
    {
        $this->actingAs($this->akun('admin'));
        $kategori = $this->kategori();
        $this->post('/dokumen', [
            'nomor' => 'DK001',
            'judul' => 'Dokumen Pertama',
            'kategori_id' => $kategori->id,
        ]);
        $this->post('/dokumen', [
            'nomor' => 'DK001',
            'judul' => 'Dokumen Duplikat',
            'kategori_id' => $kategori->id,
        ])->assertSessionHasErrors('nomor');
    }
}
