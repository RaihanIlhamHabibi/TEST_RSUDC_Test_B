<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TimRequest;
use App\Http\Resources\TimResource;
use App\Models\Tim;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class TimController extends Controller
{
    use ApiResponse;

    /**
     * Daftar tim beserta anggotanya.
     */
    public function index(): JsonResponse
    {
        $tim = Tim::with('pegawai')
            ->orderByDesc('created_at')
            ->get();

        return $this->success(
            TimResource::collection($tim),
            'Daftar tim berhasil dimuat.'
        );
    }

    /**
     * Simpan tim baru beserta anggotanya (dalam satu transaksi).
     */
    public function store(TimRequest $request): JsonResponse
    {
        $data = $request->validated();

        $tim = DB::transaction(function () use ($data) {
            $tim = Tim::create([
                'kode_tim' => $data['kode_tim'] ?? null,
                'tim_name' => $data['tim_name'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'tanggal_dibentuk' => $data['tanggal_dibentuk'] ?? null,
            ]);

            $tim->pegawai()->sync($this->petaAnggota($data['anggota']));

            return $tim;
        });

        return $this->success(
            new TimResource($tim->load('pegawai')),
            'Tim berhasil dibuat.',
            201
        );
    }

    /**
     * Detail satu tim.
     */
    public function show(Tim $tim): JsonResponse
    {
        return $this->success(
            new TimResource($tim->load('pegawai')),
            'Detail tim berhasil dimuat.'
        );
    }

    /**
     * Ubah data tim dan susunan anggotanya.
     */
    public function update(TimRequest $request, Tim $tim): JsonResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($tim, $data) {
            $tim->update([
                'kode_tim' => $data['kode_tim'] ?? null,
                'tim_name' => $data['tim_name'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'tanggal_dibentuk' => $data['tanggal_dibentuk'] ?? null,
            ]);

            $tim->pegawai()->sync($this->petaAnggota($data['anggota']));
        });

        return $this->success(
            new TimResource($tim->load('pegawai')),
            'Tim berhasil diperbarui.'
        );
    }

    /**
     * Hapus tim dari daftar.
     */
    public function destroy(Tim $tim): JsonResponse
    {
        $tim->delete();

        return $this->success(null, 'Tim berhasil dihapus.');
    }

    /**
     * Ubah daftar anggota menjadi format sync() milik Eloquent.
     *
     * @param  array<int, array{peg_id: int, peran?: string}>  $anggota
     * @return array<int, array<string, mixed>>
     */
    private function petaAnggota(array $anggota): array
    {
        return collect($anggota)
            ->mapWithKeys(function (array $item) {
                $pivot = isset($item['peran']) ? ['peran' => $item['peran']] : [];

                return [(int) $item['peg_id'] => $pivot];
            })
            ->all();
    }
}
