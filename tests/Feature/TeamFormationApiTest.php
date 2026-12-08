<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use App\Models\Tim;
use Database\Seeders\PegawaiSeeder;
use Database\Seeders\TimSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TeamFormationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_uses_the_team_formation_diagram_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('mst_tim', ['tim_id', 'tim_name']));
        $this->assertTrue(Schema::hasColumns('pegawai', ['peg_id', 'peg_nama']));
        $this->assertTrue(Schema::hasColumns('trx_tim_peg', ['tim_peg_id', 'tim_id', 'peg_id']));
        $this->assertFalse(Schema::hasTable('tim'));
        $this->assertFalse(Schema::hasTable('tim_pegawai'));

        Pegawai::create(['peg_nama' => null]);
        $this->assertDatabaseHas('pegawai', ['peg_nama' => null]);
    }

    public function test_team_and_pegawai_pages_render(): void
    {
        $this->get('/tim')->assertOk()->assertSee('name="tim_name"', false);
        $this->get('/pegawai')->assertOk()->assertSee('Master Pegawai');
    }

    public function test_api_creates_updates_and_deletes_a_team_with_pegawai_members(): void
    {
        $pegawai = Pegawai::create(['peg_nama' => 'Sari Wulandari']);

        $this->postJson('/api/tim', [
            'tim_name' => 'Tim Mutu',
            'anggota' => [['peg_id' => $pegawai->peg_id]],
        ])->assertCreated()
            ->assertJsonPath('data.tim_name', 'Tim Mutu');

        $tim = Tim::firstOrFail();
        $this->assertSame([$pegawai->peg_id], $tim->pegawai()->pluck('pegawai.peg_id')->all());
        $this->assertDatabaseHas('trx_tim_peg', [
            'tim_id' => $tim->tim_id,
            'peg_id' => $pegawai->peg_id,
        ]);

        $this->putJson("/api/tim/{$tim->tim_id}", [
            'tim_name' => 'Tim Keselamatan',
            'anggota' => [['peg_id' => $pegawai->peg_id]],
        ])->assertOk()
            ->assertJsonPath('data.tim_name', 'Tim Keselamatan');

        $this->deleteJson("/api/tim/{$tim->tim_id}")->assertOk();
        $this->assertDatabaseCount('trx_tim_peg', 0);
        $this->assertDatabaseHas('pegawai', ['peg_id' => $pegawai->peg_id]);
    }

    public function test_demo_seeders_can_be_rerun_without_duplicating_teams_or_members(): void
    {
        $this->seed(PegawaiSeeder::class);
        $this->seed(TimSeeder::class);
        $this->seed(PegawaiSeeder::class);
        $this->seed(TimSeeder::class);

        $this->assertDatabaseCount('mst_tim', 4);
        $this->assertDatabaseCount('pegawai', 28);
        $this->assertDatabaseCount('trx_tim_peg', 21);
    }
}
