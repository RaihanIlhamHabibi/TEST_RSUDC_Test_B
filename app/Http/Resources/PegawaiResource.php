<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PegawaiResource extends JsonResource
{
    /**
     * Transformasi satu pegawai menjadi array JSON.
     */
    public function toArray(Request $request): array
    {
        return [
            'peg_id' => $this->peg_id,
            'nip' => $this->nip,
            'peg_nama' => $this->peg_nama,
            'jenis_kelamin' => $this->jenis_kelamin,
            'jenis_kelamin_label' => match ($this->jenis_kelamin) {
                'L' => 'Laki-laki',
                'P' => 'Perempuan',
                default => null,
            },
            'jabatan' => $this->jabatan,
            'unit' => $this->unit,
            'email' => $this->email,
            'no_hp' => $this->no_hp,
            'inisial' => $this->inisial,
            'peran' => $this->whenPivotLoaded('trx_tim_peg', fn () => $this->pivot->peran),
        ];
    }
}
