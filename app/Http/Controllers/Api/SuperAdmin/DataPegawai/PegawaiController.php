<?php

namespace App\Http\Controllers\Api\SuperAdmin\DataPegawai;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\Profile;
use App\Models\RiwayatJabatan;
use App\Models\RiwayatPangkat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PegawaiController extends Controller
{
    // === INDEX: Daftar semua pegawai (sudah ada di jawaban sebelumnya) ===
    public function index()
    {
        $pegawais = Pegawai::with([
            'profile' => function ($query) {
                $query->select(
                    'id', 'nip', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir',
                    'jenis_kelamin', 'alamat_1_id', 'alamat_2_id', 'kode_pos', 'telepon',
                    'tmt_cpns', 'tmt_pns'
                );
            }
        ])
        ->whereNull('deleted_at')
        ->get();

        $result = [];

        foreach ($pegawais as $pegawai) {
            if (!$pegawai->profile) continue;

            $jabatanTerbaru = $pegawai->profile->riwayatJabatan()
                ->with(['jabatan:id,nama_jabatan', 'unitKerja:id,nama_unit'])
                ->orderBy('tmt_jabatan', 'desc')
                ->first();

            $pangkatTerbaru = $pegawai->profile->riwayatPangkat()
                ->with(['pangkat:id,nama_pangkat,kode_pangkat'])
                ->orderBy('tmt_sk', 'desc')
                ->first();

            $result[] = [
                'id' => $pegawai->id,
                'user_id' => $pegawai->user_id,
                'profile_id' => $pegawai->profile_id,
                'status_kepegawaian_id' => $pegawai->status_kepegawaian_id,

                'nip' => $pegawai->profile->nip,
                'nama_lengkap' => $pegawai->profile->nama_lengkap,
                'tempat_lahir' => $pegawai->profile->tempat_lahir,
                'tanggal_lahir' => $pegawai->profile->tanggal_lahir?->format('Y-m-d'),
                'jenis_kelamin' => $pegawai->profile->jenis_kelamin,
                'alamat_1_id' => $pegawai->profile->alamat_1_id,
                'alamat_2_id' => $pegawai->profile->alamat_2_id,
                'kode_pos' => $pegawai->profile->kode_pos,
                'telepon' => $pegawai->profile->telepon,
                'tmt_cpns' => $pegawai->profile->tmt_cpns?->format('Y-m-d'),
                'tmt_pns' => $pegawai->profile->tmt_pns?->format('Y-m-d'),

                'jabatan_id' => optional($jabatanTerbaru)->jabatan_id,
                'nama_jabatan' => optional($jabatanTerbaru)?->jabatan?->nama_jabatan,
                'unit_kerja_id' => optional($jabatanTerbaru)?->unit_kerja_id,
                'nama_unit_kerja' => optional($jabatanTerbaru)?->unitKerja?->nama_unit,
                'tmt_jabatan' => optional($jabatanTerbaru)?->tmt_jabatan?->format('Y-m-d'),

                'pangkat_id' => optional($pangkatTerbaru)?->pangkat_id,
                'nama_pangkat' => optional($pangkatTerbaru)?->pangkat?->nama_pangkat,
                'kode_pangkat' => optional($pangkatTerbaru)?->pangkat?->kode_pangkat,
                'tmt_pangkat' => optional($pangkatTerbaru)?->tmt_sk?->format('Y-m-d'),

                'created_at' => $pegawai->created_at?->format('Y-m-d H:i:s'),
                'updated_at' => $pegawai->updated_at?->format('Y-m-d H:i:s'),
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar pegawai berhasil dimuat.',
            'data' => $result
        ], 200);
    }

    // === SHOW: Detail pegawai berdasarkan ID ===
    public function show($id)
    {
        $pegawai = Pegawai::with([
            'profile' => function ($q) {
                $q->select('id', 'nip', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir',
                    'jenis_kelamin', 'alamat_1_id', 'alamat_2_id', 'kode_pos', 'telepon',
                    'tmt_cpns', 'tmt_pns');
            }
        ])->find($id);

        if (!$pegawai || $pegawai->deleted_at) {
            return response()->json([
                'success' => false,
                'message' => 'Pegawai tidak ditemukan.'
            ], 404);
        }

        if (!$pegawai->profile) {
            return response()->json([
                'success' => false,
                'message' => 'Profil pegawai tidak ditemukan.'
            ], 404);
        }

        $jabatanTerbaru = $pegawai->profile->riwayatJabatan()
            ->with(['jabatan:id,nama_jabatan', 'unitKerja:id,nama_unit'])
            ->orderBy('tmt_jabatan', 'desc')
            ->first();

        $pangkatTerbaru = $pegawai->profile->riwayatPangkat()
            ->with(['pangkat:id,nama_pangkat,kode_pangkat'])
            ->orderBy('tmt_sk', 'desc')
            ->first();

        $data = [
            'id' => $pegawai->id,
            'user_id' => $pegawai->user_id,
            'profile_id' => $pegawai->profile_id,
            'status_kepegawaian_id' => $pegawai->status_kepegawaian_id,

            'nip' => $pegawai->profile->nip,
            'nama_lengkap' => $pegawai->profile->nama_lengkap,
            'tempat_lahir' => $pegawai->profile->tempat_lahir,
            'tanggal_lahir' => $pegawai->profile->tanggal_lahir?->format('Y-m-d'),
            'jenis_kelamin' => $pegawai->profile->jenis_kelamin,
            'alamat_1_id' => $pegawai->profile->alamat_1_id,
            'alamat_2_id' => $pegawai->profile->alamat_2_id,
            'kode_pos' => $pegawai->profile->kode_pos,
            'telepon' => $pegawai->profile->telepon,
            'tmt_cpns' => $pegawai->profile->tmt_cpns?->format('Y-m-d'),
            'tmt_pns' => $pegawai->profile->tmt_pns?->format('Y-m-d'),

            'jabatan_id' => optional($jabatanTerbaru)->jabatan_id,
            'nama_jabatan' => optional($jabatanTerbaru)?->jabatan?->nama_jabatan,
            'unit_kerja_id' => optional($jabatanTerbaru)?->unit_kerja_id,
            'nama_unit_kerja' => optional($jabatanTerbaru)?->unitKerja?->nama_unit,
            'tmt_jabatan' => optional($jabatanTerbaru)?->tmt_jabatan?->format('Y-m-d'),

            'pangkat_id' => optional($pangkatTerbaru)?->pangkat_id,
            'nama_pangkat' => optional($pangkatTerbaru)?->pangkat?->nama_pangkat,
            'kode_pangkat' => optional($pangkatTerbaru)?->pangkat?->kode_pangkat,
            'tmt_pangkat' => optional($pangkatTerbaru)?->tmt_sk?->format('Y-m-d'),

            'created_at' => $pegawai->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $pegawai->updated_at?->format('Y-m-d H:i:s'),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Detail pegawai berhasil ditampilkan.',
            'data' => $data
        ], 200);
    }

    // === STORE: Tambah pegawai baru ===
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nip' => 'required|string|unique:profiles,nip',
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'status_kepegawaian_id' => 'required|integer|exists:status_kepegawaian,id',

            // Opsional tapi umum
            'alamat_1_id' => 'nullable|exists:alamat,id',
            'alamat_2_id' => 'nullable|exists:alamat,id',
            'kode_pos' => 'nullable|string|max:10',
            'telepon' => 'nullable|string|max:20',
            'tmt_cpns' => 'required|date',
            'tmt_pns' => 'nullable|date|after_or_equal:tmt_cpns',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            // Simpan profil
            $profile = Profile::create([
                'nip' => $request->nip,
                'nama_lengkap' => $request->nama_lengkap,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat_1_id' => $request->alamat_1_id,
                'alamat_2_id' => $request->alamat_2_id,
                'kode_pos' => $request->kode_pos,
                'telepon' => $request->telepon,
                'tmt_cpns' => $request->tmt_cpns,
                'tmt_pns' => $request->tmt_pns,
                'created_by' => auth()->id(),
            ]);

            // Simpan entitas pegawai
            $pegawai = Pegawai::create([
                'profile_id' => $profile->id,
                'status_kepegawaian_id' => $request->status_kepegawaian_id,
                'created_by' => auth()->id(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pegawai berhasil ditambahkan.',
                'data' => [
                    'id' => $pegawai->id,
                    'profile_id' => $profile->id,
                    'nip' => $profile->nip,
                    'nama_lengkap' => $profile->nama_lengkap,
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan pegawai: ' . $e->getMessage()
            ], 500);
        }
    }

    // === UPDATE: Perbarui data pegawai ===
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::find($id);
        if (!$pegawai || $pegawai->deleted_at) {
            return response()->json([
                'success' => false,
                'message' => 'Pegawai tidak ditemukan.'
            ], 404);
        }

        if (!$pegawai->profile) {
            return response()->json([
                'success' => false,
                'message' => 'Profil pegawai tidak ditemukan.'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nip' => 'required|string|unique:profiles,nip,' . $pegawai->profile->id,
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'status_kepegawaian_id' => 'required|integer|exists:status_kepegawaian,id',
            'alamat_1_id' => 'nullable|exists:alamat,id',
            'alamat_2_id' => 'nullable|exists:alamat,id',
            'kode_pos' => 'nullable|string|max:10',
            'telepon' => 'nullable|string|max:20',
            'tmt_cpns' => 'required|date',
            'tmt_pns' => 'nullable|date|after_or_equal:tmt_cpns',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            // Update profil
            $pegawai->profile->update(array_merge($request->only([
                'nip', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir',
                'jenis_kelamin', 'alamat_1_id', 'alamat_2_id', 'kode_pos',
                'telepon', 'tmt_cpns', 'tmt_pns'
            ]), ['updated_by' => auth()->id()]));

            // Update pegawai
            $pegawai->update([
                'status_kepegawaian_id' => $request->status_kepegawaian_id,
                'updated_by' => auth()->id(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data pegawai berhasil diperbarui.',
                'data' => [
                    'id' => $pegawai->id,
                    'nip' => $pegawai->profile->nip,
                    'nama_lengkap' => $pegawai->profile->nama_lengkap,
                ]
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui pegawai: ' . $e->getMessage()
            ], 500);
        }
    }

    // === DESTROY: Soft delete pegawai ===
    public function destroy($id)
    {
        $pegawai = Pegawai::find($id);
        if (!$pegawai || $pegawai->deleted_at) {
            return response()->json([
                'success' => false,
                'message' => 'Pegawai tidak ditemukan.'
            ], 404);
        }

        DB::beginTransaction();
        try {
            // Soft delete profile juga (opsional, tergantung kebijakan)
            if ($pegawai->profile) {
                $pegawai->profile->update(['deleted_by' => auth()->id()]);
                $pegawai->profile->delete();
            }

            $pegawai->update(['deleted_by' => auth()->id()]);
            $pegawai->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pegawai berhasil dihapus.'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pegawai: ' . $e->getMessage()
            ], 500);
        }
    }
}