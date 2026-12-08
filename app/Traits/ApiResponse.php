<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

/**
 * Format respons JSON yang konsisten untuk seluruh API:
 * { success, message, data } (+ errors bila ada).
 */
trait ApiResponse
{
    /**
     * Respons sukses.
     */
    protected function success(mixed $data = null, string $message = 'OK', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Respons gagal.
     */
    protected function error(string $message = 'Terjadi kesalahan', int $code = 400, mixed $errors = null): JsonResponse
    {
        $payload = [
            'success' => false,
            'message' => $message,
            'data' => null,
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $code);
    }
}
