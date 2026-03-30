<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Organisasi;
use Illuminate\Database\Seeder;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        $org = Organisasi::query()->first();
        if (! $org) {
            $org = Organisasi::query()->create(['nama' => 'Demo Organisasi']);
        }

        $target = 50;
        $created = 0;

        while ($created < $target) {
            $attrs = Anggota::factory()->make(['organisasi_id' => $org->id])->toArray();

            // Ensure NTA uniqueness across existing records
            if (isset($attrs['nta']) && Anggota::withoutGlobalScopes()->where('nta', $attrs['nta'])->exists()) {
                // skip and try again
                continue;
            }

            // If email collides (rare), skip as well
            if (isset($attrs['email']) && Anggota::withoutGlobalScopes()->where('email', $attrs['email'])->exists()) {
                continue;
            }

            Anggota::create($attrs);
            $created++;
        }
    }
}
