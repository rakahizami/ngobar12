<?php

namespace Tests\Feature;

use App\Models\Rayon;
use App\Models\Rombel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RayonRombelTest extends TestCase
{
    use RefreshDatabase;

    public function test_rayon_and_rombel_records_can_be_created(): void
    {
        Rayon::create([
            'rayon' => 'Rayon A',
            'ps' => 'Pusat',
            'no_ps' => '001',
            'jumlah_murid_rayon' => 28,
        ]);
        Rombel::create([
            'rombel' => 'X-1',
            'jumlah_murid_rombel' => 28,
        ]);

        $this->assertDatabaseHas('tb_rayon', [
            'rayon' => 'Rayon A',
            'ps' => 'Pusat',
            'no_ps' => '001',
            'jumlah_murid_rayon' => 28,
        ]);
        $this->assertDatabaseHas('tb_rombel', [
            'rombel' => 'X-1',
            'jumlah_murid_rombel' => 28,
        ]);
    }
}
