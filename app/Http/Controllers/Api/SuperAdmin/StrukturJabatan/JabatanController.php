<?php

namespace App\Http\Controllers\Api\SuperAdmin\StrukturJabatan;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\JenisJabatan;
use App\Models\Golongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JabatanController extends Controller
{
    /**
     * Tampilkan semua data jabatan (dengan relasi).
     */
    public function index()
    {
        $jabatans = Jabatan::with(['jenisJabatan', 'golongan'])
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($j) {
                return [
                    'id'                 => $j->id,
                    'kode_jabatan'       => $j->kode_jabatan,
                    'nama_jabatan'       => $j->nama_jabatan,
                    'jenis_jabatan_id'   => $j->jenis_jabatan_id,
                    'jenis_jabatan_nama' => optional($j->jenisJabatan)->nama_jenis,
                    'golongan_id'        => $j->golongan_id,
                    'golongan_nama'      => optional($j->golongan)->nama_golongan,
                    'kelas_jabatan'      => $j->kelas_jabatan,
                    'tunjangan_jabatan'  => (float) $j->tunjangan_jabatan,
                    'keterangan'         => $j->keterangan,
                    'created_at'         => optional($j->created_at)->format('Y-m-d H:i:s'),
                    'updated_at'         => optional($j->updated_at)->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data jabatan berhasil ditampilkan.',
            'data'    => $jabatans
        ], 200);
    }

    /**
     * Tambah data jabatan baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_jabatan'       => 'required|string|max:50|unique:jabatan,kode_jabatan',
            'nama_jabatan'       => 'required|string|max:255',
            'jenis_jabatan_id'   => 'required|exists:jenis_jabatan,id',
            'golongan_id'        => 'required|exists:golongan,id',
            'kelas_jabatan'      => 'nullable|integer|min:1|max:20',
            'tunjangan_jabatan'  => 'nullable|numeric|min:0',
            'keterangan'         => 'nullable|string',
        ], [
            'kode_jabatan.required'     => 'Kode jabatan wajib diisi.',
            'kode_jabatan.unique'       => 'Kode jabatan sudah ada.',
            'nama_jabatan.required'     => 'Nama jabatan wajib diisi.',
            'jenis_jabatan_id.exists'   => 'Jenis jabatan tidak valid.',
            'golongan_id.exists'        => 'Golongan tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data jabatan.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $jabatan = Jabatan::create([
            'kode_jabatan'      => $request->kode_jabatan,
            'nama_jabatan'      => $request->nama_jabatan,
            'jenis_jabatan_id'  => $request->jenis_jabatan_id,
            'golongan_id'       => $request->golongan_id,
            'kelas_jabatan'     => $request->kelas_jabatan,
            'tunjangan_jabatan' => $request->tunjangan_jabatan ?? 0,
            'keterangan'        => $request->keterangan,
            'created_by'        => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data jabatan berhasil ditambahkan.',
            'data'    => [
                'id'                => $jabatan->id,
                'kode_jabatan'      => $jabatan->kode_jabatan,
                'nama_jabatan'      => $jabatan->nama_jabatan,
                'jenis_jabatan_id'  => $jabatan->jenis_jabatan_id,
                'golongan_id'       => $jabatan->golongan_id,
                'kelas_jabatan'     => $jabatan->kelas_jabatan,
                'tunjangan_jabatan' => (float) $jabatan->tunjangan_jabatan,
                'keterangan'        => $jabatan->keterangan,
                'created_at'        => optional($jabatan->created_at)->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * Detail jabatan berdasarkan ID.
     */
    public function show($id)
    {
        $jabatan = Jabatan::with(['jenisJabatan', 'golongan'])->find($id);

        if (!$jabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Data jabatan tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail jabatan berhasil ditampilkan.',
            'data'    => [
                'id'                 => $jabatan->id,
                'kode_jabatan'       => $jabatan->kode_jabatan,
                'nama_jabatan'       => $jabatan->nama_jabatan,
                'jenis_jabatan_id'   => $jabatan->jenis_jabatan_id,
                'jenis_jabatan_nama' => optional($jabatan->jenisJabatan)->nama_jenis,
                'golongan_id'        => $jabatan->golongan_id,
                'golongan_nama'      => optional($jabatan->golongan)->nama_golongan,
                'kelas_jabatan'      => $jabatan->kelas_jabatan,
                'tunjangan_jabatan'  => (float) $jabatan->tunjangan_jabatan,
                'keterangan'         => $jabatan->keterangan,
                'created_at'         => optional($jabatan->created_at)->format('Y-m-d H:i:s'),
                'updated_at'         => optional($jabatan->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Perbarui data jabatan.
     */
    public function update(Request $request, $id)
    {
        $jabatan = Jabatan::find($id);

        if (!$jabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Data jabatan tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kode_jabatan'       => 'required|string|max:50|unique:jabatan,kode_jabatan,' . $id,
            'nama_jabatan'       => 'required|string|max:255',
            'jenis_jabatan_id'   => 'required|exists:jenis_jabatan,id',
            'golongan_id'        => 'required|exists:golongan,id',
            'kelas_jabatan'      => 'nullable|integer|min:1|max:20',
            'tunjangan_jabatan'  => 'nullable|numeric|min:0',
            'keterangan'         => 'nullable|string',
        ], [
            'kode_jabatan.required'     => 'Kode jabatan wajib diisi.',
            'kode_jabatan.unique'       => 'Kode jabatan sudah ada.',
            'nama_jabatan.required'     => 'Nama jabatan wajib diisi.',
            'jenis_jabatan_id.exists'   => 'Jenis jabatan tidak valid.',
            'golongan_id.exists'        => 'Golongan tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data jabatan.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $jabatan->update([
            'kode_jabatan'      => $request->kode_jabatan,
            'nama_jabatan'      => $request->nama_jabatan,
            'jenis_jabatan_id'  => $request->jenis_jabatan_id,
            'golongan_id'       => $request->golongan_id,
            'kelas_jabatan'     => $request->kelas_jabatan,
            'tunjangan_jabatan' => $request->tunjangan_jabatan ?? 0,
            'keterangan'        => $request->keterangan,
            'updated_by'        => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data jabatan berhasil diperbarui.',
            'data'    => [
                'id'                => $jabatan->id,
                'kode_jabatan'      => $jabatan->kode_jabatan,
                'nama_jabatan'      => $jabatan->nama_jabatan,
                'jenis_jabatan_id'  => $jabatan->jenis_jabatan_id,
                'golongan_id'       => $jabatan->golongan_id,
                'kelas_jabatan'     => $jabatan->kelas_jabatan,
                'tunjangan_jabatan' => (float) $jabatan->tunjangan_jabatan,
                'keterangan'        => $jabatan->keterangan,
                'updated_at'        => optional($jabatan->updated_at)->format('Y-m-d H:i:s'),
            ]
        ], 200);
    }

    /**
     * Hapus jabatan (soft delete) dengan penanganan status yang jelas.
     */
    public function destroy($id)
    {
      
        $jabatan = Jabatan::withTrashed()->find($id);

        if (!$jabatan) {
            return response()->json([
                'success' => false,
                'message' => 'Data jabatan tidak ditemukan di database.'
            ], 404);
        }

        // Cegah penghapusan ulang jika sudah di-soft delete
        if ($jabatan->trashed()) {
            return response()->json([
                'success' => false,
                'message' => 'Data jabatan sudah dalam status terhapus. Tidak dapat dihapus ulang.'
            ], 400);
        }


        try {
   
            $jabatan->update(['deleted_by' => auth()->id()]);
            $jabatan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data jabatan berhasil dihapus.'
            ], 200);
        } catch (\Exception $e) {
            \Log::error('Gagal menghapus jabatan ID ' . $id . ': ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat menghapus data. Silakan coba lagi.'
            ], 500);
        }
    }
}