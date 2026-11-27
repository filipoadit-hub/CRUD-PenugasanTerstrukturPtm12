<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_can_create_read_update_and_delete_a_mahasiswa(): void
    {
        $data = [
            'nim' => '2026001',
            'nama' => 'Ayu Lestari',
            'prodi' => 'Teknik Informatika',
            'angkatan' => 2026,
        ];

        $this->getJson('/api/mahasiswa')
            ->assertOk()
            ->assertExactJson([]);

        $this->postJson('/api/mahasiswa', $data)
            ->assertCreated()
            ->assertJsonPath('nim', '2026001')
            ->assertJsonPath('nama', 'Ayu Lestari');

        $mahasiswa = Mahasiswa::where('nim', '2026001')->firstOrFail();

        $this->getJson('/api/mahasiswa')
            ->assertOk()
            ->assertJsonFragment(['nim' => '2026001']);

        $this->getJson("/api/mahasiswa/{$mahasiswa->id}")
            ->assertOk()
            ->assertJsonPath('prodi', 'Teknik Informatika');

        $this->putJson("/api/mahasiswa/{$mahasiswa->id}", [
            ...$data,
            'nama' => 'Ayu Lestari Putri',
        ])->assertOk()
            ->assertJsonPath('nama', 'Ayu Lestari Putri');

        $this->patchJson("/api/mahasiswa/{$mahasiswa->id}", [
            'prodi' => 'Sistem Informasi',
        ])->assertOk()
            ->assertJsonPath('prodi', 'Sistem Informasi')
            ->assertJsonPath('nama', 'Ayu Lestari Putri');

        $this->deleteJson("/api/mahasiswa/{$mahasiswa->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('mahasiswas', ['id' => $mahasiswa->id]);
    }

    public function test_api_rejects_duplicate_nim_and_invalid_partial_updates(): void
    {
        Mahasiswa::create([
            'nim' => '2026001',
            'nama' => 'Ayu Lestari',
            'prodi' => 'Teknik Informatika',
            'angkatan' => 2026,
        ]);

        $this->postJson('/api/mahasiswa', [
            'nim' => '2026001',
            'nama' => 'Mahasiswa Duplikat',
            'prodi' => 'Teknik Informatika',
            'angkatan' => 2026,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('nim');

        $this->patchJson('/api/mahasiswa/1', ['angkatan' => 2200])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('angkatan');
    }
}
