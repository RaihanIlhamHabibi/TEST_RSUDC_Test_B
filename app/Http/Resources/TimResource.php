<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimResource extends JsonResource
{
    /**
     * Transformasi satu tim beserta ketua dan anggotanya.
     */
    public function toArray(Request $request): array
    {
        $this->resource->loadMissing('pegawai');

        return [
            'tim_id' => $this->tim_id,
            'kode_tim' => $this->kode_tim,
            'tim_name' => $this->tim_name,
            'deskripsi' => $this->deskripsi,
            'tanggal_dibentuk' => $this->tanggal_dibentuk?->format('Y-m-d'),
            'tanggal_dibentuk_label' => $this->tanggal_dibentuk?->translatedFormat('d F Y'),
            'jumlah_anggota' => $this->pegawai->count(),
            'ketua' => $this->ketua ? new PegawaiResource($this->ketua) : null,
            'anggota' => PegawaiResource::collection($this->anggota),
            'anggota_semua' => PegawaiResource::collection($this->pegawai),
            'dibuat_pada' => $this->created_at?->toDateTimeString(),
        ];
    }
}
