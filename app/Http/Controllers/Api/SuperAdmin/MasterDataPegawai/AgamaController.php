<?php

namespace App\Http\Controllers\Api\SuperAdmin\MasterDataPegawai;

use App\Http\Controllers\Controller;
use App\Models\Agama;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AgamaController extends Controller
{
    public function index()
    {
        $agamas = Agama::orderBy('id', 'asc')
            ->get()
            ->map(function ($agama) {
                return [
                    'id'         => $agama->id,
                    'nama_agama' => $agama->nama_agama,
                    'created_at' => optional($agama->created_at)->format('Y-m-d H:i:s'),
                    'updated_at' => optional($agama->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data agama berhasil ditampilkan.',
            'data'    => $agamas
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_agama' => 'required|string|max:255|unique:agama,nama_agama',
        ], [
            'nama_agama.required' => 'Nama agama wajib diisi.',
            'nama_agama.unique'   => 'Nama agama sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data agama.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $agama = Agama::create([
            'nama_agama' => $request->nama_agama,
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data agama berhasil ditambahkan.',
            'data'    => [
                'id'         => $agama->id,
                'nama_agama' => $agama->nama_agama,
                'created_at' => optional($agama->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    public function show($id)
    {
        $agama = Agama::find($id);

        if (!$agama) {
            return response()->json([
                'success' => false,
                'message' => 'Data agama tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data agama berhasil ditampilkan.',
            'data'    => [
                'id'         => $agama->id,
                'nama_agama' => $agama->nama_agama,
                'created_at' => optional($agama->created_at)->format('Y-m-d H:i:s'),
                'updated_at' => optional($agama->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $agama = Agama::find($id);

        if (!$agama) {
            return response()->json([
                'success' => false,
                'message' => 'Data agama tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_agama' => 'required|string|max:255|unique:agama,nama_agama,' . $id,
        ], [
            'nama_agama.required' => 'Nama agama wajib diisi.',
            'nama_agama.unique'   => 'Nama agama sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data agama.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $agama->update([
            'nama_agama' => $request->nama_agama,
            'updated_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data agama berhasil diperbarui.',
            'data'    => [
                'id'         => $agama->id,
                'nama_agama' => $agama->nama_agama,
                'updated_at' => optional($agama->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    public function destroy($id)
    {
        $agama = Agama::withTrashed()->find($id);

        if (!$agama) {
            return response()->json([
                'success' => false,
                'message' => 'Data agama tidak ditemukan.'
            ], 404);
        }

        // Catat siapa yang menghapus
        $agama->update(['deleted_by' => auth()->id()]);

        // Soft delete
        $agama->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data agama berhasil dihapus.'
        ], 200);
    }
}