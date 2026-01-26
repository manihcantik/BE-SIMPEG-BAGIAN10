<?php

namespace App\Http\Controllers\Api\SuperAdmin\MasterDataPegawai;

use App\Http\Controllers\Controller;
use App\Models\Pendidikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PendidikanController extends Controller
{
    public function index()
    {
        $pendidikans = Pendidikan::orderBy('id', 'asc')
            ->get()
            ->map(function ($p) {
                return [
                    'id'       => $p->id,
                    'jenjang'  => $p->jenjang,
                    'created_at' => optional($p->created_at)->format('Y-m-d H:i:s'),
                    'updated_at' => optional($p->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data jenjang pendidikan berhasil ditampilkan.',
            'data'    => $pendidikans
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jenjang' => 'required|string|max:255|unique:pendidikan,jenjang',
        ], [
            'jenjang.required' => 'Jenjang pendidikan wajib diisi.',
            'jenjang.unique'   => 'Jenjang pendidikan sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data jenjang pendidikan.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $pendidikan = Pendidikan::create([
            'jenjang'    => $request->jenjang,
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data jenjang pendidikan berhasil ditambahkan.',
            'data'    => [
                'id'         => $pendidikan->id,
                'jenjang'    => $pendidikan->jenjang,
                'created_at' => optional($pendidikan->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    public function show($id)
    {
        $pendidikan = Pendidikan::find($id);

        if (!$pendidikan) {
            return response()->json([
                'success' => false,
                'message' => 'Data jenjang pendidikan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail jenjang pendidikan berhasil ditampilkan.',
            'data'    => [
                'id'         => $pendidikan->id,
                'jenjang'    => $pendidikan->jenjang,
                'created_at' => optional($pendidikan->created_at)->format('Y-m-d H:i:s'),
                'updated_at' => optional($pendidikan->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $pendidikan = Pendidikan::find($id);

        if (!$pendidikan) {
            return response()->json([
                'success' => false,
                'message' => 'Data jenjang pendidikan tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'jenjang' => 'required|string|max:255|unique:pendidikan,jenjang,' . $id,
        ], [
            'jenjang.required' => 'Jenjang pendidikan wajib diisi.',
            'jenjang.unique'   => 'Jenjang pendidikan sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data jenjang pendidikan.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $pendidikan->update([
            'jenjang'    => $request->jenjang,
            'updated_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data jenjang pendidikan berhasil diperbarui.',
            'data'    => [
                'id'         => $pendidikan->id,
                'jenjang'    => $pendidikan->jenjang,
                'updated_at' => optional($pendidikan->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    public function destroy($id)
    {
        $pendidikan = Pendidikan::find($id);

        if (!$pendidikan) {
            return response()->json([
                'success' => false,
                'message' => 'Data jenjang pendidikan tidak ditemukan.'
            ], 404);
        }

        $pendidikan->update(['deleted_by' => auth()->id()]);
        $pendidikan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data jenjang pendidikan berhasil dihapus.'
        ], 200);
    }
}