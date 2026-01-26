<?php

namespace App\Http\Controllers\Api\SuperAdmin\MasterDataPegawai;

use App\Http\Controllers\Controller;
use App\Models\StatusKawin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StatusKawinController extends Controller
{
    public function index()
    {
        $statuses = StatusKawin::orderBy('id', 'asc')
            ->get()
            ->map(function ($s) {
                return [
                    'id'       => $s->id,
                    'status'   => $s->status,
                    'created_at' => optional($s->created_at)->format('Y-m-d H:i:s'),
                    'updated_at' => optional($s->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data status kawin berhasil ditampilkan.',
            'data'    => $statuses
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|string|max:255|unique:status_kawin,status',
        ], [
            'status.required' => 'Status kawin wajib diisi.',
            'status.unique'   => 'Status kawin sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data status kawin.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $status = StatusKawin::create([
            'status'     => $request->status,
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data status kawin berhasil ditambahkan.',
            'data'    => [
                'id'         => $status->id,
                'status'     => $status->status,
                'created_at' => optional($status->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    public function show($id)
    {
        $status = StatusKawin::find($id);

        if (!$status) {
            return response()->json([
                'success' => false,
                'message' => 'Data status kawin tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail status kawin berhasil ditampilkan.',
            'data'    => [
                'id'         => $status->id,
                'status'     => $status->status,
                'created_at' => optional($status->created_at)->format('Y-m-d H:i:s'),
                'updated_at' => optional($status->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $status = StatusKawin::find($id);

        if (!$status) {
            return response()->json([
                'success' => false,
                'message' => 'Data status kawin tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|string|max:255|unique:status_kawin,status,' . $id,
        ], [
            'status.required' => 'Status kawin wajib diisi.',
            'status.unique'   => 'Status kawin sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data status kawin.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $status->update([
            'status'     => $request->status,
            'updated_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data status kawin berhasil diperbarui.',
            'data'    => [
                'id'         => $status->id,
                'status'     => $status->status,
                'updated_at' => optional($status->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    public function destroy($id)
    {
        $status = StatusKawin::find($id);

        if (!$status) {
            return response()->json([
                'success' => false,
                'message' => 'Data status kawin tidak ditemukan.'
            ], 404);
        }

        $status->update(['deleted_by' => auth()->id()]);
        $status->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data status kawin berhasil dihapus.'
        ], 200);
    }
}