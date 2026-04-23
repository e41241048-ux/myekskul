<?php

namespace Database\Factories;

use App\Models\Anggota;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnggotaFactory extends Factory
{
    protected $model = Anggota::class;

    public function definition()
    {
        $genders = ['L', 'P'];
        $kelas = ['X', 'XI', 'XII'];
        $agama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];

        return [
            'organisasi_id' => null,
            'nta' => $this->faker->unique()->numerify('20####'),
            'nama_lengkap' => $this->faker->name(),
            'tempat_lahir' => $this->faker->city(),
            'gender' => $this->faker->randomElement($genders),
            'tanggal_lahir' => $this->faker->date(),
            'kelas' => $this->faker->randomElement($kelas),
            'agama' => $this->faker->randomElement($agama),
            'jabatan' => $this->faker->randomElement(['Anggota', 'Ketua', 'Wakil', 'Sekretaris', 'Bendahara']),
            'email' => $this->faker->unique()->safeEmail(),
            'alamat' => $this->faker->address(),
            'no_hp' => $this->faker->phoneNumber(),
        ];
    }
}
