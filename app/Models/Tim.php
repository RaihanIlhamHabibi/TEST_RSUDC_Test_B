<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

class Tim extends Model
{
    protected $table = 'mst_tim';

    protected $primaryKey = 'tim_id';

    protected $fillable = ['tim_name', 'kode_tim', 'deskripsi', 'tanggal_dibentuk'];

    protected function casts(): array
    {
        return [
            'tanggal_dibentuk' => 'date',
        ];
    }

    /**
     * Relasi ke pegawai melalui tabel pivot trx_tim_peg.
     */
    public function pegawai(): BelongsToMany
    {
        return $this->belongsToMany(Pegawai::class, 'trx_tim_peg', 'tim_id', 'peg_id', 'tim_id', 'peg_id')
            ->withPivot(['tim_peg_id', 'peran'])
            ->withTimestamps();
    }

    /**
     * Ketua tim diambil dari pivot (peran = 'Ketua').
     * Memanfaatkan koleksi relasi yang sudah ter-load agar tidak menambah query.
     */
    public function getKetuaAttribute(): ?Pegawai
    {
        return $this->anggotaRelasi()->firstWhere('pivot.peran', 'Ketua');
    }

    /**
     * Seluruh anggota tim selain ketua.
     */
    public function getAnggotaAttribute(): Collection
    {
        return $this->anggotaRelasi()
            ->reject(fn (Pegawai $p) => ($p->pivot->peran ?? null) === 'Ketua')
            ->values();
    }

    /**
     * Ambil koleksi pegawai dari relasi yang sudah di-load bila ada.
     */
    private function anggotaRelasi(): Collection
    {
        return $this->relationLoaded('pegawai')
            ? $this->getRelation('pegawai')
            : $this->pegawai()->get();
    }
}
