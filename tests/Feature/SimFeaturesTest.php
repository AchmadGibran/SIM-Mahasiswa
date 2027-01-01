<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class SimFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'staff'): User
    {
        $u = User::factory()->create();
        $u->forceFill(['role' => $role])->save();

        return $u;
    }

    private function mhs(): Mahasiswa
    {
        $p = Prodi::create(['kode_prodi' => 'TI', 'nama_prodi' => 'Teknik Informatika']);

        return Mahasiswa::create(['nim' => '2026001', 'nama' => 'Budi Santoso', 'jenis_kelamin' => 'Laki-laki', 'prodi_id' => $p->id]);
    }

    public function test_staff_tidak_bisa_hapus_tetapi_admin_bisa(): void
    {
        $m = $this->mhs();
        $this->actingAs($this->user('staff'))->delete(route('mahasiswa.destroy', $m))->assertForbidden();
        $this->actingAs($this->user('admin'))->delete(route('mahasiswa.destroy', $m))->assertRedirect();
        $this->assertDatabaseMissing('mahasiswas', ['id' => $m->id]);
    }

    public function test_verifikasi_wajib_signed(): void
    {
        $m = $this->mhs();
        $this->get(route('verifikasi', $m))->assertForbidden();
        $this->get(URL::signedRoute('verifikasi', ['mahasiswa' => $m->id]))->assertOk()->assertSee('Budi Santoso');
    }

    public function test_pencarian_dan_kartu_dan_export(): void
    {
        $m = $this->mhs();
        $u = $this->user();
        $this->actingAs($u)->getJson(route('search', ['q' => 'Budi']))->assertOk()->assertJsonFragment(['title' => 'Budi Santoso']);
        $this->actingAs($u)->get(route('mahasiswa.kartu', $m))->assertOk();
        $this->actingAs($u)->get(route('mahasiswa.export'))->assertOk();
    }

    public function test_halaman_profil_tidak_error(): void
    {
        $this->actingAs($this->user())->get('/profile')->assertOk();
    }

    public function test_dashboard_dan_riwayat(): void
    {
        $this->actingAs($this->user('admin'))->get(route('dashboard'))->assertOk();
        $this->actingAs($this->user('admin'))->get(route('riwayat'))->assertOk();
        $this->actingAs($this->user('staff'))->get(route('riwayat'))->assertForbidden();
    }

    public function test_aktivitas_tercatat_saat_create_via_http(): void
    {
        $p = Prodi::create(['kode_prodi' => 'SI', 'nama_prodi' => 'Sistem Informasi']);
        $this->actingAs($this->user())->post(route('mahasiswa.store'), [
            'nim' => '999', 'nama' => 'Tes Log', 'jenis_kelamin' => 'Perempuan', 'prodi_id' => $p->id,
        ])->assertRedirect();
        $this->assertTrue(ActivityLog::where('action', 'created')->where('subject_label', 'Tes Log')->exists());
    }
}
