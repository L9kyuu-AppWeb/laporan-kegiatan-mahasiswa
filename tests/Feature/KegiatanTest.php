<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KegiatanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->withoutMiddleware();

        // Mock Vite
        $this->mock(\Illuminate\Foundation\Vite::class, function ($mock) {
            $mock->shouldReceive('__invoke')->andReturn(new \Illuminate\Support\HtmlString(''));
        });
    }

    public function test_it_can_display_dashboard()
    {
        $response = $this->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
        $response->assertViewHas('stats');
    }

    public function test_it_can_display_kegiatan_index()
    {
        Kegiatan::factory()->count(3)->create();

        $response = $this->get(route('kegiatan.index'));

        $response->assertStatus(200);
        $response->assertViewIs('kegiatan.index');
        $response->assertViewHas('kegiatans');
    }

    public function test_it_can_create_kegiatan_with_files()
    {
        Storage::fake('public');

        $file1 = UploadedFile::fake()->create('surat.pdf', 100);
        $file2 = UploadedFile::fake()->image('bukti.jpg');

        $data = [
            'nama' => 'Test Student',
            'program_studi' => 'Teknologi Informasi',
            'tahun' => 2024,
            'kategori' => 'Kompetisi',
            'tanggal' => '2024-05-09',
            'tingkat' => 'Nasional',
            'kegiatan' => 'Lomba Test',
            'tempat' => 'Jakarta',
            'pelaksanaan' => 'Offline',
            'kepesertaan' => 'Individu',
            'surat_tugas' => $file1,
            'bukti_kegiatan' => $file2,
        ];

        $response = $this->post(route('kegiatan.store'), $data);

        $response->assertRedirect(route('kegiatan.index'));
        $this->assertDatabaseHas('kegiatans', [
            'nama' => 'Test Student',
            'kegiatan' => 'Lomba Test'
        ]);

        $kegiatan = Kegiatan::first();
        Storage::disk('public')->assertExists($kegiatan->surat_tugas);
        Storage::disk('public')->assertExists($kegiatan->bukti_kegiatan);
        
        // Check helper logic
        $status = $kegiatan->getDocumentStatus('surat_tugas');
        $this->assertEquals('Selesai', $status['status']);
        $this->assertTrue($status['uploaded']);

        $statusLaporan = $kegiatan->getDocumentStatus('laporan');
        $this->assertEquals('Belum', $statusLaporan['status']);
        $this->assertFalse($statusLaporan['uploaded']);
    }

    public function test_it_can_update_kegiatan_and_replace_files()
    {
        $this->withoutExceptionHandling();
        Storage::fake('public');
        $kegiatan = Kegiatan::create([
            'nama' => 'Old Name',
            'program_studi' => 'TI',
            'tahun' => 2023,
            'kategori' => 'Rekognisi',
            'tanggal' => '2023-01-01',
            'tingkat' => 'Lokal',
            'kegiatan' => 'Old Activity',
            'kepesertaan' => 'Individu',
            'surat_tugas' => 'old/path.pdf'
        ]);

        $newFile = UploadedFile::fake()->create('new_surat.pdf', 200);

        $response = $this->put(route('kegiatan.update', $kegiatan), [
            'nama' => 'Updated Name',
            'program_studi' => 'TI',
            'tahun' => 2023,
            'kategori' => 'Rekognisi',
            'tanggal' => '2023-01-01',
            'tingkat' => 'Lokal',
            'kegiatan' => 'Updated Activity',
            'tempat' => 'Zoom',
            'pelaksanaan' => 'Online',
            'kepesertaan' => 'Individu',
            'surat_tugas' => $newFile,
        ]);

        $response->assertRedirect(route('kegiatan.index'));
        $this->assertDatabaseHas('kegiatans', ['nama' => 'Updated Name']);
        
        $kegiatan->refresh();
        $this->assertNotEquals('old/path.pdf', $kegiatan->surat_tugas);
        Storage::disk('public')->assertExists($kegiatan->surat_tugas);
    }

    public function test_it_can_delete_kegiatan_and_files()
    {
        Storage::fake('public');
        $path = 'test/file.pdf';
        Storage::disk('public')->put($path, 'dummy content');

        $kegiatan = Kegiatan::create([
            'nama' => 'To Delete',
            'program_studi' => 'TI',
            'tahun' => 2023,
            'kategori' => 'Rekognisi',
            'tanggal' => '2023-01-01',
            'tingkat' => 'Lokal',
            'kegiatan' => 'To Delete',
            'kepesertaan' => 'Individu',
            'surat_tugas' => $path
        ]);

        $response = $this->delete(route('kegiatan.destroy', $kegiatan));

        $response->assertRedirect(route('kegiatan.index'));
        $this->assertDatabaseMissing('kegiatans', ['id' => $kegiatan->id]);
        Storage::disk('public')->assertMissing($path);
    }
}
