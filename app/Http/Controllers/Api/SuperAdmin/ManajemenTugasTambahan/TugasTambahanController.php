<?php

namespace App\Http\Controllers\Api\SuperAdmin\ManajemenTugasTambahan;

use App\Http\Controllers\Controller;
use App\Models\TugasTambahan;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TugasTambahanController extends Controller
{
    /**
     * Tampilkan semua data tugas tambahan (dengan relasi unit kerja).
     */
    public function index()
    {
        $tugasTambahan = TugasTambahan::with('unitKerja')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($t) {
                return [
                    'id'                => $t->id,
                    'nama_tugas'        => $t->nama_tugas,
                    'unit_kerja_id'     => $t->unit_kerja_id,
                    'unit_kerja_nama'   => optional($t->unitKerja)->nama_unit_kerja,
                    'keterangan'        => $t->keterangan,
                    'created_at'        => optional($t->created_at)->format('Y-m-d H:i:s'),
                    'updated_at'        => optional($t->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data tugas tambahan berhasil ditampilkan.',
            'data'    => $tugasTambahan
        ], 200);
    }

    /**
     * Tambah data tugas tambahan baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_tugas'    => 'required|string|max:255',
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'keterangan'    => 'nullable|string',
        ], [
            'nama_tugas.required'   => 'Nama tugas wajib diisi.',
            'unit_kerja_id.required'=> 'Unit kerja wajib dipilih.',
            'unit_kerja_id.exists'  => 'Unit kerja tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data tugas tambahan.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $tugasTambahan = TugasTambahan::create([
            'nama_tugas'    => $request->nama_tugas,
            'unit_kerja_id' => $request->unit_kerja_id,
            'keterangan'    => $request->keterangan,
            'created_by'    => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data tugas tambahan berhasil ditambahkan.',
            'data'    => [
                'id'                => $tugasTambahan->id,
                'nama_tugas'        => $tugasTambahan->nama_tugas,
                'unit_kerja_id'     => $tugasTambahan->unit_kerja_id,
                'unit_kerja_nama'   => optional($tugasTambahan->unitKerja)->nama_unit_kerja,
                'keterangan'        => $tugasTambahan->keterangan,
                'created_at'        => optional($tugasTambahan->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * Detail tugas tambahan berdasarkan ID.
     */
    public function show($id)
    {
        $tugasTambahan = TugasTambahan::with('unitKerja')->find($id);

        if (!$tugasTambahan) {
            return response()->json([
                'success' => false,
                'message' => 'Data tugas tambahan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail tugas tambahan berhasil ditampilkan.',
            'data'    => [
                'id'                => $tugasTambahan->id,
                'nama_tugas'        => $tugasTambahan->nama_tugas,
                'unit_kerja_id'     => $tugasTambahan->unit_kerja_id,
                'unit_kerja_nama'   => optional($tugasTambahan->unitKerja)->nama_unit_kerja,
                'keterangan'        => $tugasTambahan->keterangan,
                'created_at'        => optional($tugasTambahan->created_at)->format('Y-m-d H:i:s'),
                'updated_at'        => optional($tugasTambahan->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Perbarui data tugas tambahan.
     */
    public function update(Request $request, $id)
    {
        $tugasTambahan = TugasTambahan::find($id);

        if (!$tugasTambahan) {
            return response()->json([
                'success' => false,
                'message' => 'Data tugas tambahan tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_tugas'    => 'required|string|max:255',
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'keterangan'    => 'nullable|string',
        ], [
            'nama_tugas.required'   => 'Nama tugas wajib diisi.',
            'unit_kerja_id.required'=> 'Unit kerja wajib dipilih.',
            'unit_kerja_id.exists'  => 'Unit kerja tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data tugas tambahan.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $tugasTambahan->update([
            'nama_tugas'    => $request->nama_tugas,
            'unit_kerja_id' => $request->unit_kerja_id,
            'keterangan'    => $request->keterangan,
            'updated_by'    => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data tugas tambahan berhasil diperbarui.',
            'data'    => [
                'id'                => $tugasTambahan->id,
                'nama_tugas'        => $tugasTambahan->nama_tugas,
                'unit_kerja_id'     => $tugasTambahan->unit_kerja_id,
                'unit_kerja_nama'   => optional($tugasTambahan->unitKerja)->nama_unit_kerja,
                'keterangan'        => $tugasTambahan->keterangan,
                'updated_at'        => optional($tugasTambahan->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Hapus tugas tambahan (soft delete) dengan penanganan status yang jelas.
     */
    public function destroy($id)
    {
        $tugasTambahan = TugasTambahan::withTrashed()->find($id);

        if (!$tugasTambahan) {
            return response()->json([
                'success' => false,
                'message' => 'Data tugas tambahan tidak ditemukan di database.'
            ], 404);
        }

        // Cegah penghapusan ulang jika sudah di-soft delete
        if ($tugasTambahan->trashed()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tugas tambahan sudah dalam status terhapus. Tidak dapat dihapus ulang.'
            ], 400);
        }

        try {
            $tugasTambahan->update(['deleted_by' => auth()->id()]);
            $tugasTambahan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data tugas tambahan berhasil dihapus.'
            ], 200);
        } catch (\Exception $e) {
            \Log::error('Gagal menghapus tugas tambahan ID ' . $id . ': ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat menghapus data. Silakan coba lagi.'
            ], 500);
        }
    }
}