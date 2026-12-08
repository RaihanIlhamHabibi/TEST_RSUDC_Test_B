<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TimRequest extends FormRequest
{
    /**
     * Semua request diizinkan (API stateless).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk tambah / ubah data tim.
     */
    public function rules(): array
    {
        // Saat update, abaikan baris tim yang sedang diubah.
        $tim = $this->route('tim');
        $timId = is_object($tim) ? $tim->tim_id : $tim;

        return [
            'kode_tim' => ['nullable', 'string', 'max:50', Rule::unique('mst_tim', 'kode_tim')->ignore($timId, 'tim_id')],
            'tim_name' => ['required', 'string', 'max:150', Rule::unique('mst_tim', 'tim_name')->ignore($timId, 'tim_id')],
            'deskripsi' => ['nullable', 'string'],
            'tanggal_dibentuk' => ['nullable', 'date'],

            'anggota' => ['required', 'array', 'min:1'],
            'anggota.*.peg_id' => ['required', 'integer', 'exists:pegawai,peg_id', 'distinct'],
            'anggota.*.peran' => ['nullable', Rule::in(['Ketua', 'Anggota'])],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_tim.unique' => 'Kode tim sudah digunakan.',
            'tim_name.required' => 'Nama tim wajib diisi.',
            'tim_name.unique' => 'Nama tim sudah digunakan.',
            'anggota.required' => 'Minimal pilih satu anggota tim.',
            'anggota.min' => 'Minimal pilih satu anggota tim.',
            'anggota.*.peg_id.exists' => 'Pegawai yang dipilih tidak ditemukan.',
            'anggota.*.peg_id.distinct' => 'Pegawai tidak boleh dipilih lebih dari sekali.',
            'anggota.*.peran.in' => 'Peran hanya boleh "Ketua" atau "Anggota".',
        ];
    }
}
