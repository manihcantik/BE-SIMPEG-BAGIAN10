<?php

namespace App\Http\Controllers\Api\SuperAdmin\MasterDataPegawai;

use App\Http\Controllers\Controller;
use App\Models\GolonganDarah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GolonganDarahController extends Controller
{
    public function index()
    {
        $golongans = GolonganDarah::orderBy('id', 'asc')
            ->get()
            ->map(function ($g) {
                return [
                    'id'       => $g->id,
                    'status'   => $g->status,
                    'created_at' => optional($g->created_at)->format('Y-m-d H:i:s'),
                    'updated_at' => optional($g->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data golongan darah berhasil ditampilkan.',
            'data'    => $golongans
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|string|max:10|unique:golongan_darah,status',
        ], [
            'status.required' => 'Golongan darah wajib diisi.',
            'status.unique'   => 'Golongan darah sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data golongan darah.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $golongan = GolonganDarah::create([
            'status'     => $request->status,
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data golongan darah berhasil ditambahkan.',
            'data'    => [
                'id'         => $golongan->id,
                'status'     => $golongan->status,
                'created_at' => optional($golongan->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    public function show($id)
    {
        $golongan = GolonganDarah::find($id);

        if (!$golongan) {
            return response()->json([
                'success' => false,
                'message' => 'Data golongan darah tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail golongan darah berhasil ditampilkan.',
            'data'    => [
                'id'         => $golongan->id,
                'status'     => $golongan->status,
                'created_at' => optional($golongan->created_at)->format('Y-m-d H:i:s'),
                'updated_at' => optional($golongan->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $golongan = GolonganDarah::find($id);

        if (!$golongan) {
            return response()->json([
                'success' => false,
                'message' => 'Data golongan darah tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|string|max:10|unique:golongan_darah,status,' . $id,
        ], [
            'status.required' => 'Golongan darah wajib diisi.',
            'status.unique'   => 'Golongan darah sudah ada.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data golongan darah.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $golongan->update([
            'status'     => $request->status,
            'updated_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data golongan darah berhasil diperbarui.',
            'data'    => [
                'id'         => $golongan->id,
                'status'     => $golongan->status,
                'updated_at' => optional($golongan->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    public function destroy($id)
    {
        $golongan = GolonganDarah::find($id);

        if (!$golongan) {
            return response()->json([
                'success' => false,
                'message' => 'Data golongan darah tidak ditemukan.'
            ], 404);
        }

        $golongan->update(['deleted_by' => auth()->id()]);
        $golongan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data golongan darah berhasil dihapus.'
        ], 200);
    }
}