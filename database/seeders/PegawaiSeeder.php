<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Seeder;

class PegawaiSeeder extends Seeder
{
    /**
     * Master pegawai RSUD Cengkareng.
     * Data ditulis eksplisit agar realistis dan konsisten (aman dijalankan ulang).
     *
     * Format: [nip, nama, jenis_kelamin, jabatan, unit, email, no_hp]
     */
    private array $pegawai = [
        ['198503122010011001', 'dr. Budi Santoso, Sp.PD', 'L', 'Dokter Spesialis Penyakit Dalam', 'Instalasi Rawat Inap', 'budi.santoso@rsudcengkareng.go.id', '081210100001'],
        ['198801152012012002', 'dr. Siti Nurhaliza', 'P', 'Dokter Umum', 'IGD', 'siti.nurhaliza@rsudcengkareng.go.id', '081210100002'],
        ['199002202013011003', 'dr. Andi Pratama', 'L', 'Dokter Umum', 'Poliklinik', 'andi.pratama@rsudcengkareng.go.id', '081210100003'],
        ['198705102011012004', 'dr. Maya Kusuma, Sp.A', 'P', 'Dokter Spesialis Anak', 'Poliklinik', 'maya.kusuma@rsudcengkareng.go.id', '081210100004'],
        ['198909182014012005', 'Ns. Rina Wati, S.Kep', 'P', 'Perawat Ahli', 'Instalasi Rawat Inap', 'rina.wati@rsudcengkareng.go.id', '081210100005'],
        ['198612252010011006', 'Agus Setiawan, S.Kep', 'L', 'Perawat Ahli', 'IGD', 'agus.setiawan@rsudcengkareng.go.id', '081210100006'],
        ['199203012015012007', 'Dewi Lestari, A.Md.Kep', 'P', 'Perawat Pelaksana', 'Instalasi Rawat Inap', 'dewi.lestari@rsudcengkareng.go.id', '081210100007'],
        ['199508122016011008', 'Rizky Ramadhan, A.Md.Kep', 'L', 'Perawat Pelaksana', 'IGD', 'rizky.ramadhan@rsudcengkareng.go.id', '081210100008'],
        ['198802072011011009', 'Apt. Hendra Gunawan, S.Farm', 'L', 'Apoteker', 'Instalasi Farmasi', 'hendra.gunawan@rsudcengkareng.go.id', '081210100009'],
        ['199304172015012010', 'Rani Puspita, A.Md.Farm', 'P', 'Asisten Apoteker', 'Instalasi Farmasi', 'rani.puspita@rsudcengkareng.go.id', '081210100010'],
        ['199106232013011011', 'Fajar Nugroho, A.Md.AK', 'L', 'Analis Laboratorium', 'Laboratorium', 'fajar.nugroho@rsudcengkareng.go.id', '081210100011'],
        ['199407192016012012', 'Indah Permata, A.Md.AK', 'P', 'Analis Laboratorium', 'Laboratorium', 'indah.permata@rsudcengkareng.go.id', '081210100012'],
        ['198911052012011013', 'Bayu Saputra, A.Md.Rad', 'L', 'Radiografer', 'Radiologi', 'bayu.saputra@rsudcengkareng.go.id', '081210100013'],
        ['199509282016012014', 'Nia Kurniawati, A.Md.Rad', 'P', 'Radiografer', 'Radiologi', 'nia.kurniawati@rsudcengkareng.go.id', '081210100014'],
        ['199012112013012015', 'Tri Handayani, S.Gz', 'P', 'Nutrisionis', 'Instalasi Gizi', 'tri.handayani@rsudcengkareng.go.id', '081210100015'],
        ['198804142011011016', 'Doni Iskandar, S.Gz', 'L', 'Nutrisionis', 'Instalasi Gizi', 'doni.iskandar@rsudcengkareng.go.id', '081210100016'],
        ['199310302014011017', 'Eko Prasetyo, S.Kom', 'L', 'Pranata Komputer', 'IT/SIMRS', 'eko.prasetyo@rsudcengkareng.go.id', '081210100017'],
        ['199601182017012018', 'Wulan Sari, S.Kom', 'P', 'Staf IT/SIMRS', 'IT/SIMRS', 'wulan.sari@rsudcengkareng.go.id', '081210100018'],
        ['198703262010011019', 'Bambang Wijaya, S.E', 'L', 'Bendahara', 'Keuangan', 'bambang.wijaya@rsudcengkareng.go.id', '081210100019'],
        ['198909142012012020', 'Sri Mulyani, S.E', 'P', 'Bendahara', 'Keuangan', 'sri.mulyani@rsudcengkareng.go.id', '081210100020'],
        ['198812202011011021', 'Ahmad Fauzi, S.Psi', 'L', 'Staf SDM', 'SDM', 'ahmad.fauzi@rsudcengkareng.go.id', '081210100021'],
        ['199205052014012022', 'Lina Marlina, S.Psi', 'P', 'Staf SDM', 'SDM', 'lina.marlina@rsudcengkareng.go.id', '081210100022'],
        ['199101172013011023', 'Yusuf Maulana, A.Md.RMIK', 'L', 'Rekam Medis', 'Rekam Medis', 'yusuf.maulana@rsudcengkareng.go.id', '081210100023'],
        ['199608232017012024', 'Putri Amelia, A.Md.RMIK', 'P', 'Rekam Medis', 'Rekam Medis', 'putri.amelia@rsudcengkareng.go.id', '081210100024'],
        ['198506302010011025', 'Joko Susilo', 'L', 'Pramu Kebersihan', 'Rumah Tangga', 'joko.susilo@rsudcengkareng.go.id', '081210100025'],
        ['198907212012012026', 'Marwati', 'P', 'Pramu Kebersihan', 'Rumah Tangga', 'marwati@rsudcengkareng.go.id', '081210100026'],
        ['197803152008012027', 'dr. Ratna Sari, MARS', 'P', 'Dokter Spesialis Penyakit Dalam', 'Manajemen', 'ratna.sari@rsudcengkareng.go.id', '081210100027'],
        ['198611112011011028', 'Hendrik Saputra, S.Kep', 'L', 'Perawat Ahli', 'Keperawatan', 'hendrik.saputra@rsudcengkareng.go.id', '081210100028'],
    ];

    public function run(): void
    {
        foreach ($this->pegawai as $row) {
            [$nip, $nama, $jenisKelamin, $jabatan, $unit, $email, $noHp] = $row;

            Pegawai::updateOrCreate(
                ['nip' => $nip],
                [
                    'peg_nama' => $nama,
                    'jenis_kelamin' => $jenisKelamin,
                    'jabatan' => $jabatan,
                    'unit' => $unit,
                    'email' => $email,
                    'no_hp' => $noHp,
                ]
            );
        }
    }
}
