<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * Mengembalikan response JSON untuk proses yang berhasil.
     */
    protected function successResponse($data = null, string $message = 'Berhasil', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    /**
     * Mengembalikan response JSON berhasil dengan data pagination.
     */
    protected function paginatedResponse($resource, string $message = 'Data berhasil diambil'): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $resource->items(),
            'meta'    => [
                'current_page' => $resource->currentPage(),
                'last_page'    => $resource->lastPage(),
                'per_page'     => $resource->perPage(),
                'total'        => $resource->total(),
            ],
        ]);
    }

    /**
     * Mengembalikan response JSON untuk error.
     */
    protected function errorResponse(string $message = 'Terjadi kesalahan', int $code = 400, $errors = null): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    /**
     * Mengembalikan response JSON ketika data tidak ditemukan.
     */
    protected function notFoundResponse(string $message = 'Data tidak ditemukan'): JsonResponse
    {
        return $this->errorResponse($message, 404);
    }

    /**
     * Mengembalikan response JSON ketika pengguna belum terautentikasi.
     */
    protected function unauthorizedResponse(string $message = 'Tidak memiliki akses'): JsonResponse
    {
        return $this->errorResponse($message, 401);
    }

    /**
     * Mengembalikan response JSON ketika akses ditolak.
     */
    protected function forbiddenResponse(string $message = 'Akses ditolak'): JsonResponse
    {
        return $this->errorResponse($message, 403);
    }

    /**
     * Mengembalikan response JSON ketika data berhasil dibuat.
     */
    protected function createdResponse($data = null, string $message = 'Data berhasil dibuat'): JsonResponse
    {
        return $this->successResponse($data, $message, 201);
    }

    /**
     * Mengembalikan response tanpa konten (biasanya untuk proses delete).
     */
    protected function noContentResponse(): JsonResponse
    {
        return response()->json(null, 204);
    }
}
