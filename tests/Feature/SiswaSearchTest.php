<?php

namespace Tests\Feature;

use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_search_siswa_by_name_or_class(): void
    {
        Siswa::create(['nama' => 'Andi', 'kelas' => 'XII A']);
        Siswa::create(['nama' => 'Budi', 'kelas' => 'XI B']);

        $response = $this->get('/siswa?search=andi');

        $response->assertOk();
        $response->assertSee('Andi');
        $response->assertDontSee('Budi');
    }
}
