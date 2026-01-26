<?php

namespace App\Http\Controllers\Api\SuperAdmin\MasterDataPegawai;

use App\Http\Controllers\Controller;
use App\Models\StatusKepegawaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StatusKepegawaianController extends Controller
{
    /**
     * ==================================================
     * TAMPILKAN SEMUA STATUS KEPEGAWAIAN
     * GET /api/super-admin/master-data-pegawai/status-kepegawaian
     * ==================================================
     */
    public function index()
    {
        $statuses = StatusKepegawaian::orderBy('id', 'asc')
            ->get()
            ->map(function ($status) {
                return [
                    'id'          => $status->id,
                    'nama_status' => $status->nama_status,
                    'created_at'  => optional($status->created_at)->format('Y-m-d H:i:s'),
                    'updated_at'  => optional($status->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data status kepegawaian berhasil ditampilkan.',
            'data'    => $statuses
        ], 200);
    }

    /**
     * ==================================================
     * TAMBAH STATUS KEPEGAWAIAN
     * POST /api/super-admin/master-data-pegawai/status-kepegawaian
     * ==================================================
     */
    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'nama_status' => 'required|string|max:255|unique:status_kepegawaian,nama_status',
            ],
            [
                'nama_status.required' => 'Nama status wajib diisi.',
                'nama_status.unique'   => 'Nama status sudah ada.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan status kepegawaian.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $status = StatusKepegawaian::create([
            'nama_status' => $request->nama_status,
            'created_by'  => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status kepegawaian berhasil ditambahkan.',
            'data'    => [
                'id'          => $status->id,
                'nama_status' => $status->nama_status,
                'created_at'  => optional($status->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * ==================================================
     * DETAIL STATUS KEPEGAWAIAN
     * GET /api/super-admin/master-data-pegawai/status-kepegawaian/{id}
     * ==================================================
     */
    public function show($id)
    {
        $status = StatusKepegawaian::find($id);

        if (! $status) {
            return response()->json([
                'success' => false,
                'message' => 'Status kepegawaian tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail status kepegawaian berhasil ditampilkan.',
            'data'    => [
                'id'          => $status->id,
                'nama_status' => $status->nama_status,
                'created_at'  => optional($status->created_at)->format('Y-m-d H:i:s'),
                'updated_at'  => optional($status->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * ==================================================
     * UPDATE STATUS KEPEGAWAIAN
     * PUT /api/super-admin/master-data-pegawai/status-kepegawaian/{id}
     * ==================================================
     */
    public function update(Request $request, $id)
    {
        $status = StatusKepegawaian::find($id);

        if (! $status) {
            return response()->json([
                'success' => false,
                'message' => 'Status kepegawaian tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make(
            $request->all(),
            [
                'nama_status' => 'required|string|max:255|unique:status_kepegawaian,nama_status,' . $id,
            ],
            [
                'nama_status.required' => 'Nama status wajib diisi.',
                'nama_status.unique'   => 'Nama status sudah ada.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status kepegawaian.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $status->update([
            'nama_status' => $request->nama_status,
            'updated_by'  => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status kepegawaian berhasil diperbarui.',
            'data'    => [
                'id'          => $status->id,
                'nama_status' => $status->nama_status,
                'updated_at'  => optional($status->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * ==================================================
     * HAPUS STATUS KEPEGAWAIAN
     * DELETE /api/super-admin/master-data-pegawai/status-kepegawaian/{id}
     * ==================================================
     */
    public function destroy($id)
    {
        $status = StatusKepegawaian::find($id);

        if (! $status) {
            return response()->json([
                'success' => false,
                'message' => 'Status kepegawaian tidak ditemukan.'
            ], 404);
        }

        $status->update([
            'deleted_by' => auth()->id(),
        ]);

        $status->delete();

        return response()->json([
            'success' => true,
            'message' => 'Status kepegawaian berhasil dihapus.'
        ], 200);
    }
}
