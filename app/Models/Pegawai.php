<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pegawai extends Model
{
    // Nama tabel mengikuti konvensi Laravel (jamak) sehingga perlu di-set manual.
    protected $table = 'pegawai';

    protected $primaryKey = 'peg_id';

    protected $fillable = [
        'peg_nama',
        'nip',
        'jenis_kelamin',
        'jabatan',
        'unit',
        'email',
        'no_hp',
    ];

    protected function casts(): array
    {
        return [
            'jenis_kelamin' => 'string',
        ];
    }

    /**
     * Relasi ke tim melalui tabel pivot trx_tim_peg.
     */
    public function tim(): BelongsToMany
    {
        return $this->belongsToMany(Tim::class, 'trx_tim_peg', 'peg_id', 'tim_id', 'peg_id', 'tim_id')
            ->withPivot(['tim_peg_id', 'peran'])
            ->withTimestamps();
    }

    /**
     * Inisial nama untuk ditampilkan pada avatar bulat.
     */
    public function getInisialAttribute(): string
    {
        $kata = array_filter(preg_split('/\s+/', trim((string) $this->peg_nama)));

        $inisial = '';
        foreach ($kata as $k) {
            $inisial .= mb_strtoupper(mb_substr($k, 0, 1));
            if (mb_strlen($inisial) >= 2) {
                break;
            }
        }

        return $inisial !== '' ? $inisial : '?';
    }

    /**
     * Scope pencarian untuk endpoint master pegawai (?q=).
     */
    public function scopeCari(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('peg_nama', 'like', "%{$term}%")
                ->orWhere('nip', 'like', "%{$term}%")
                ->orWhere('jabatan', 'like', "%{$term}%")
                ->orWhere('unit', 'like', "%{$term}%");
        });
    }
}
