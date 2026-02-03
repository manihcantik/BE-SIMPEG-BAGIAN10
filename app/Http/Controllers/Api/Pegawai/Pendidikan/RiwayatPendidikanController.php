<?php

namespace App\Http\Controllers\Api\Pegawai\Pendidikan;

use App\Http\Controllers\Controller;
use App\Models\RiwayatPendidikanPegawai; // ✔️ Sudah diimpor
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RiwayatPendidikanController extends Controller
{
    private function authorizePegawaiAccess($profileId)
    {
        $user = Auth::user();

        if (! $user) abort(401, 'Tidak terotentikasi.');
        if ((int) $user->role_id !== 2) abort(403, 'Akses ditolak. Hanya pegawai.');
        if (! $user->profile_id) abort(403, 'Profil pegawai belum tersedia.');
        if ((int) $user->profile_id !== (int) $profileId) abort(403, 'Hanya boleh akses data sendiri.');

        return (int) $profileId;
    }

    public function index(Request $request, $profileId): JsonResponse
    {
        $this->authorizePegawaiAccess($profileId);

        $pendidikanList = RiwayatPendidikanPegawai::with('jenjangPendidikan')
            ->where('profile_id', $profileId)
            ->orderBy('tahun_lulus', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $pendidikanList
        ]);
    }

    public function store(Request $request, $profileId): JsonResponse
    {
        $this->authorizePegawaiAccess($profileId);

        $validator = Validator::make($request->all(), [
            'pendidikan_id'         => 'required|exists:pendidikan,id',
            'nama_institusi'        => 'required|string|max:255',
            'fakultas'              => 'nullable|string|max:255',
            'program_studi'         => 'nullable|string|max:255',
            'nomor_ijazah'          => 'nullable|string|max:100',
            'tahun_lulus'           => 'required|integer|min:1900|max:' . date('Y'),
            'kota_pendidikan'       => 'nullable|string|max:100',
            'penandatangan_ijazah'  => 'nullable|string|max:255',
            'keterangan'            => 'nullable|string',
        ], [
            'pendidikan_id.required' => 'Jenjang pendidikan wajib diisi.',
            'pendidikan_id.exists'   => 'Jenjang pendidikan tidak valid.',
            'nama_institusi.required' => 'Nama institusi wajib diisi.',
            'tahun_lulus.required'   => 'Tahun lulus wajib diisi.',
            'tahun_lulus.integer'    => 'Tahun lulus harus berupa angka.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $pendidikan = RiwayatPendidikanPegawai::create([
            'profile_id'            => $profileId,
            'pendidikan_id'         => $request->pendidikan_id,
            'nama_institusi'        => $request->nama_institusi,
            'fakultas'              => $request->fakultas,
            'program_studi'         => $request->program_studi,
            'nomor_ijazah'          => $request->nomor_ijazah,
            'tahun_lulus'           => $request->tahun_lulus,
            'kota_pendidikan'       => $request->kota_pendidikan,
            'penandatangan_ijazah'  => $request->penandatangan_ijazah,
            'keterangan'            => $request->keterangan,
        ]);

        $pendidikan->load('jenjangPendidikan');

        return response()->json([
            'success' => true,
            'message' => 'Data pendidikan berhasil ditambahkan.',
            'data' => $pendidikan
        ], 201);
    }

    public function show($profileId, $id): JsonResponse
    {
        $this->authorizePegawaiAccess($profileId);

        $pendidikan = RiwayatPendidikanPegawai::with('jenjangPendidikan')
            ->where('profile_id', $profileId)
            ->find($id);

        if (! $pendidikan) {
            abort(404, 'Data pendidikan tidak ditemukan.');
        }

        return response()->json([
            'success' => true,
            'data' => $pendidikan
        ]);
    }

    public function update(Request $request, $profileId, $id): JsonResponse
    {
        $this->authorizePegawaiAccess($profileId);

        $pendidikan = RiwayatPendidikanPegawai::where('profile_id', $profileId)->find($id);

        if (! $pendidikan) {
            abort(404, 'Data pendidikan tidak ditemukan.');
        }

        $validator = Validator::make($request->all(), [
            'pendidikan_id'         => 'required|exists:pendidikan,id',
            'nama_institusi'        => 'required|string|max:255',
            'fakultas'              => 'nullable|string|max:255',
            'program_studi'         => 'nullable|string|max:255',
            'nomor_ijazah'          => 'nullable|string|max:100',
            'tahun_lulus'           => 'required|integer|min:1900|max:' . date('Y'),
            'kota_pendidikan'       => 'nullable|string|max:100',
            'penandatangan_ijazah'  => 'nullable|string|max:255',
            'keterangan'            => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $pendidikan->update($request->only([
            'pendidikan_id',
            'nama_institusi',
            'fakultas',
            'program_studi',
            'nomor_ijazah',
            'tahun_lulus',
            'kota_pendidikan',
            'penandatangan_ijazah',
            'keterangan'
        ]));

        $pendidikan->load('jenjangPendidikan');

        return response()->json([
            'success' => true,
            'message' => 'Data pendidikan berhasil diperbarui.',
            'data' => $pendidikan
        ]);
    }

    public function destroy($profileId, $id): JsonResponse
    {
        $this->authorizePegawaiAccess($profileId);

        $pendidikan = RiwayatPendidikanPegawai::where('profile_id', $profileId)->find($id);

        if (! $pendidikan) {
            abort(404, 'Data pendidikan tidak ditemukan.');
        }

        $pendidikan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data pendidikan berhasil dihapus.'
        ]);
    }
}