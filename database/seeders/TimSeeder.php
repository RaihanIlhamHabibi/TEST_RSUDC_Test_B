<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use App\Models\Tim;
use Illuminate\Database\Seeder;

class TimSeeder extends Seeder
{
    /**
     * Contoh tim beserta susunan anggotanya.
     * Anggota direferensikan lewat NIP agar tidak bergantung pada ID yang berubah.
     *
     * Format: kode tim, tim_name, deskripsi, tanggal dibentuk, [nip => peran]
     */
    private array $tim = [
        [
            'TIM-SIMRS',
            'Tim SIMRS',
            'Tim pengelola dan pengembangan Sistem Informasi Manajemen Rumah Sakit.',
            '2024-02-05',
            [
                '199310302014011017' => 'Ketua',   // Eko Prasetyo
                '199601182017012018' => 'Anggota', // Wulan Sari
                '199101172013011023' => 'Anggota', // Yusuf Maulana
                '199608232017012024' => 'Anggota', // Putri Amelia
                '199304172015012010' => 'Anggota', // Rani Puspita
            ],
        ],
        [
            'TIM-MUTU',
            'Tim Peningkatan Mutu',
            'Tim yang menangani akreditasi dan peningkatan mutu pelayanan rumah sakit.',
            '2023-08-17',
            [
                '197803152008012027' => 'Ketua',   // dr. Ratna Sari
                '198909182014012005' => 'Anggota', // Ns. Rina Wati
                '198611112011011028' => 'Anggota', // Hendrik Saputra
                '198909142012012020' => 'Anggota', // Sri Mulyani
                '199012112013012015' => 'Anggota', // Tri Handayani
            ],
        ],
        [
            'TIM-BENCANA',
            'Tim Penanggulangan Bencana',
            'Tim siaga penanggulangan bencana dan kegawatdaruratan rumah sakit.',
            '2024-05-20',
            [
                '198612252010011006' => 'Ketua',   // Agus Setiawan
                '199508122016011008' => 'Anggota', // Rizky Ramadhan
                '198909182014012005' => 'Anggota', // Ns. Rina Wati
                '198506302010011025' => 'Anggota', // Joko Susilo
                '198907212012012026' => 'Anggota', // Marwati
                '199106232013011011' => 'Anggota', // Fajar Nugroho
                '198911052012011013' => 'Anggota', // Bayu Saputra
            ],
        ],
        [
            'TIM-KP',
            'Tim Keselamatan Pasien',
            'Tim penerapan keselamatan pasien dan pencegahan infeksi nosokomial.',
            '2024-09-12',
            [
                '198801152012012002' => 'Ketua',   // dr. Siti Nurhaliza
                '198503122010011001' => 'Anggota', // dr. Budi Santoso
                '198802072011011009' => 'Anggota', // Apt. Hendra Gunawan
                '199407192016012012' => 'Anggota', // Indah Permata
            ],
        ],
    ];

    public function run(): void
    {
        // Peta NIP => id pegawai, satu query untuk seluruh seeder.
        $pegawaiId = Pegawai::pluck('peg_id', 'nip');

        foreach ($this->tim as [$kode, $nama, $deskripsi, $tanggal, $anggota]) {
            $tim = Tim::updateOrCreate(
                ['kode_tim' => $kode],
                [
                    'tim_name' => $nama,
                    'deskripsi' => $deskripsi,
                    'tanggal_dibentuk' => $tanggal,
                ]
            );

            $sinkron = [];
            foreach ($anggota as $nip => $peran) {
                if ($pegawaiId->has($nip)) {
                    $sinkron[$pegawaiId[$nip]] = ['peran' => $peran];
                }
            }

            $tim->pegawai()->sync($sinkron);
        }
    }
}
