<?php

namespace Tests\Feature;

use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\User;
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

    public function test_authenticated_user_can_manage_rayon_records(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('rayon.index'))
            ->assertOk()
            ->assertSee('Data Rayon');

        $this->post(route('rayon.store'), [
            'rayon' => 'Rayon B',
            'ps' => 'Pusat 2',
            'no_ps' => '002',
            'jumlah_murid_rayon' => 31,
        ])->assertRedirect(route('rayon.index'));

        $rayon = Rayon::query()->where('rayon', 'Rayon B')->firstOrFail();

        $this->get(route('rayon.edit', $rayon))->assertOk()->assertSee('Pusat 2');

        $this->put(route('rayon.update', $rayon), [
            'rayon' => 'Rayon C',
            'ps' => 'Pusat 3',
            'no_ps' => '003',
            'jumlah_murid_rayon' => 32,
        ])->assertRedirect(route('rayon.index'));

        $this->assertDatabaseHas('tb_rayon', [
            'id' => $rayon->id,
            'rayon' => 'Rayon C',
            'jumlah_murid_rayon' => 32,
        ]);

        $this->delete(route('rayon.destroy', $rayon))->assertRedirect(route('rayon.index'));
        $this->assertDatabaseMissing('tb_rayon', ['id' => $rayon->id]);
    }

    public function test_authenticated_user_can_manage_rombel_records(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('rombel.index'))
            ->assertOk()
            ->assertSee('Data Rombel');

        $this->post(route('rombel.store'), [
            'rombel' => 'X-2',
            'jumlah_murid_rombel' => 30,
        ])->assertRedirect(route('rombel.index'));

        $rombel = Rombel::query()->where('rombel', 'X-2')->firstOrFail();

        $this->get(route('rombel.edit', $rombel))->assertOk()->assertSee('X-2');

        $this->put(route('rombel.update', $rombel), [
            'rombel' => 'X-3',
            'jumlah_murid_rombel' => 29,
        ])->assertRedirect(route('rombel.index'));

        $this->assertDatabaseHas('tb_rombel', [
            'id' => $rombel->id,
            'rombel' => 'X-3',
            'jumlah_murid_rombel' => 29,
        ]);

        $this->delete(route('rombel.destroy', $rombel))->assertRedirect(route('rombel.index'));
        $this->assertDatabaseMissing('tb_rombel', ['id' => $rombel->id]);
    }

    public function test_data_management_requires_authentication(): void
    {
        $this->get(route('rayon.index'))
            ->assertRedirect(route('login'));

        $this->get(route('rombel.index'))
            ->assertRedirect(route('login'));
    }
}
