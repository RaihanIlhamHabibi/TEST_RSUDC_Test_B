<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PegawaiResource;
use App\Models\Pegawai;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    use ApiResponse;

    /**
     * Daftar master pegawai. Mendukung pencarian server-side via ?q=.
     */
    public function index(Request $request): JsonResponse
    {
        $pegawai = Pegawai::query()
            ->cari($request->query('q'))
            ->orderBy('peg_nama')
            ->get();

        return $this->success(
            PegawaiResource::collection($pegawai),
            'Daftar pegawai berhasil dimuat.'
        );
    }

    /**
     * Detail satu pegawai.
     */
    public function show(Pegawai $pegawai): JsonResponse
    {
        return $this->success(
            new PegawaiResource($pegawai),
            'Detail pegawai berhasil dimuat.'
        );
    }
}
