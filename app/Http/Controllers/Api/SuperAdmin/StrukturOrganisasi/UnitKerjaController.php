<?php

namespace App\Http\Controllers\Api\SuperAdmin\StrukturOrganisasi;

use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UnitKerjaController extends Controller
{
    /**
     * Tampilkan semua unit kerja (dengan induk jika ada).
     */
    public function index()
    {
        $units = UnitKerja::with('parent:id,nama_unit')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($u) {
                return [
                    'id'         => $u->id,
                    'nama_unit'  => $u->nama_unit,
                    'jenis_unit' => $u->jenis_unit,
                    'parent_id'  => $u->parent_id,
                    'parent_nama'=> optional($u->parent)->nama_unit,
                    'created_at' => optional($u->created_at)->format('Y-m-d H:i:s'),
                    'updated_at' => optional($u->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data unit kerja berhasil ditampilkan.',
            'data'    => $units
        ], 200);
    }

    /**
     * Tambah unit kerja baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_unit'  => 'required|string|max:255',
            'jenis_unit' => 'required|string|max:100',
            'parent_id'  => 'nullable|exists:unit_kerja,id',
        ], [
            'nama_unit.required'  => 'Nama unit wajib diisi.',
            'jenis_unit.required' => 'Jenis unit wajib diisi.',
            'parent_id.exists'    => 'Unit induk tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data unit kerja.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $unit = UnitKerja::create([
            'nama_unit'  => $request->nama_unit,
            'jenis_unit' => $request->jenis_unit,
            'parent_id'  => $request->parent_id,
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data unit kerja berhasil ditambahkan.',
            'data'    => [
                'id'         => $unit->id,
                'nama_unit'  => $unit->nama_unit,
                'jenis_unit' => $unit->jenis_unit,
                'parent_id'  => $unit->parent_id,
                'created_at' => optional($unit->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * Detail unit kerja berdasarkan ID.
     */
    public function show($id)
    {
        $unit = UnitKerja::with('parent:id,nama_unit')->find($id);

        if (!$unit) {
            return response()->json([
                'success' => false,
                'message' => 'Data unit kerja tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail unit kerja berhasil ditampilkan.',
            'data'    => [
                'id'         => $unit->id,
                'nama_unit'  => $unit->nama_unit,
                'jenis_unit' => $unit->jenis_unit,
                'parent_id'  => $unit->parent_id,
                'parent_nama'=> optional($unit->parent)->nama_unit,
                'created_at' => optional($unit->created_at)->format('Y-m-d H:i:s'),
                'updated_at' => optional($unit->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Perbarui data unit kerja.
     */
    public function update(Request $request, $id)
    {
        $unit = UnitKerja::find($id);

        if (!$unit) {
            return response()->json([
                'success' => false,
                'message' => 'Data unit kerja tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_unit'  => 'required|string|max:255',
            'jenis_unit' => 'required|string|max:100',
            'parent_id'  => 'nullable|exists:unit_kerja,id',
        ], [
            'nama_unit.required'  => 'Nama unit wajib diisi.',
            'jenis_unit.required' => 'Jenis unit wajib diisi.',
            'parent_id.exists'    => 'Unit induk tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data unit kerja.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $unit->update([
            'nama_unit'  => $request->nama_unit,
            'jenis_unit' => $request->jenis_unit,
            'parent_id'  => $request->parent_id,
            'updated_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data unit kerja berhasil diperbarui.',
            'data'    => [
                'id'         => $unit->id,
                'nama_unit'  => $unit->nama_unit,
                'jenis_unit' => $unit->jenis_unit,
                'parent_id'  => $unit->parent_id,
                'updated_at' => optional($unit->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Hapus unit kerja (soft delete).
     */
    public function destroy($id)
    {
        $unit = UnitKerja::find($id);

        if (!$unit) {
            return response()->json([
                'success' => false,
                'message' => 'Data unit kerja tidak ditemukan.'
            ], 404);
        }

        $unit->update(['deleted_by' => auth()->id()]);
        $unit->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data unit kerja berhasil dihapus.'
        ], 200);
    }
}