<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Pegawai;
use App\Models\RiwayatJabatan;
use App\Models\RiwayatPendidikan;
use App\Models\Keluarga;
use App\Models\User;
use App\Models\ManajemenAdmin;
use App\Models\UnitKerja;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * ==================================================
     * DASHBOARD SUPER ADMIN - OVERVIEW & STATISTICS
     * GET /api/super-admin/dashboard
     * ==================================================
     */
    public function index(Request $request)
    {
        try {
            // ========== FILTER ==========
            $unitKerjaId = $request->get('unit_kerja_id');
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');

            // ========== SUMMARY ==========
            $summary = $this->getSummary($unitKerjaId, $startDate, $endDate);

            // ========== STATISTIK PEGAWAI ==========
            $pegawaiStats = $this->getPegawaiStatistics($unitKerjaId, $startDate, $endDate);

            // ========== STATISTIK JABATAN ==========
            $jabatanStats = $this->getJabatanStatistics($unitKerjaId, $startDate, $endDate);

            // ========== STATISTIK PENDIDIKAN ==========
            $pendidikanStats = $this->getPendidikanStatistics($unitKerjaId, $startDate, $endDate);

            // ========== STATISTIK KELUARGA ==========
            $keluargaStats = $this->getKeluargaStatistics($unitKerjaId, $startDate, $endDate);

            // ========== STATISTIK UNIT KERJA ==========
            $unitKerjaStats = $this->getUnitKerjaStatistics($unitKerjaId);

            // ========== STATISTIK ADMIN ==========
            $adminStats = $this->getAdminStatistics($unitKerjaId);

            // ========== AKTIVITAS TERBARU ==========
            $aktivitasTerbaru = $this->getAktivitasTerbaru($unitKerjaId, 10);

            // ========== CHART DATA ==========
            $chartData = $this->getChartData($unitKerjaId);

            return response()->json([
                'success' => true,
                'message' => 'Dashboard data berhasil diambil.',
                'data' => [
                    'summary' => $summary,
                    'pegawai' => $pegawaiStats,
                    'jabatan' => $jabatanStats,
                    'pendidikan' => $pendidikanStats,
                    'keluarga' => $keluargaStats,
                    'unit_kerja' => $unitKerjaStats,
                    'admin' => $adminStats,
                    'aktivitas_terbaru' => $aktivitasTerbaru,
                    'chart_data' => $chartData,
                ]
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Dashboard Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data dashboard.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * ==================================================
     * GET SUMMARY DATA
     * ==================================================
     */
    private function getSummary($unitKerjaId = null, $startDate = null, $endDate = null)
    {
        // Query untuk pegawai dengan filter unit kerja
        $queryPegawai = Profile::query();
        if ($unitKerjaId) {
            $queryPegawai->whereHas('pegawai', function($q) use ($unitKerjaId) {
                $q->where('unit_kerja_id', $unitKerjaId);
            });
        }

        // Query untuk riwayat jabatan dengan filter unit kerja
        $queryRiwayatJabatan = RiwayatJabatan::query();
        if ($unitKerjaId) {
            $queryRiwayatJabatan->where('unit_kerja_id', $unitKerjaId);
        }

        // Query untuk keluarga dengan filter unit kerja
        $queryKeluarga = Keluarga::query();
        if ($unitKerjaId) {
            $queryKeluarga->whereHas('profile.pegawai', function($q) use ($unitKerjaId) {
                $q->where('unit_kerja_id', $unitKerjaId);
            });
        }

        // Apply date filter
        if ($startDate && $endDate) {
            $queryPegawai->whereBetween('created_at', [$startDate, $endDate]);
            $queryRiwayatJabatan->whereBetween('created_at', [$startDate, $endDate]);
            $queryKeluarga->whereBetween('created_at', [$startDate, $endDate]);
        }

        $totalPegawai = $queryPegawai->count();
        $totalRiwayatJabatan = $queryRiwayatJabatan->count();
        $totalRiwayatPendidikan = RiwayatPendidikan::count(); // Tidak ada filter unit kerja langsung
        $totalAnggotaKeluarga = $queryKeluarga->count();

        // Pegawai aktif (yang punya riwayat jabatan aktif)
        $pegawaiAktifQuery = RiwayatJabatan::where('is_aktif', true);
        if ($unitKerjaId) {
            $pegawaiAktifQuery->where('unit_kerja_id', $unitKerjaId);
        }
        $pegawaiAktif = $pegawaiAktifQuery->distinct('profile_id')->count('profile_id');

        // Total admin
        $totalAdminQuery = ManajemenAdmin::whereNull('deleted_at');
        if ($unitKerjaId) {
            $totalAdminQuery->where('unit_kerja_id', $unitKerjaId);
        }
        $totalAdmin = $totalAdminQuery->count();

        // Total user (Super Admin + Admin)
        $totalUser = User::whereNull('deleted_at')->count();

        return [
            'total_pegawai' => $totalPegawai,
            'total_admin' => $totalAdmin,
            'total_user' => $totalUser,
            'pegawai_aktif' => $pegawaiAktif,
            'total_riwayat_jabatan' => $totalRiwayatJabatan,
            'total_riwayat_pendidikan' => $totalRiwayatPendidikan,
            'total_anggota_keluarga' => $totalAnggotaKeluarga,
        ];
    }

    /**
     * ==================================================
     * GET PEGAWAI STATISTICS
     * ==================================================
     */
    private function getPegawaiStatistics($unitKerjaId = null, $startDate = null, $endDate = null)
    {
        $query = Pegawai::query()->with('profile');

        // Apply unit kerja filter
        if ($unitKerjaId) {
            $query->where('unit_kerja_id', $unitKerjaId);
        }

        // Apply date filter
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $pegawaiList = $query->get();

        // Jenis Pegawai
        $jenisPegawai = $pegawaiList->groupBy('jenis_pegawai_id')
            ->map(function($group) {
                return $group->count();
            })
            ->toArray();

        // Status Kepegawaian
        $statusKepegawaian = $pegawaiList->groupBy('status_kepegawaian_id')
            ->map(function($group) {
                return $group->count();
            })
            ->toArray();

        // Golongan
        $golongan = $pegawaiList->groupBy('golongan_id')
            ->map(function($group) {
                return $group->count();
            })
            ->toArray();

        // Jenis Kelamin (dari profile)
        $jenisKelamin = $pegawaiList->map(function($p) {
            return optional($p->profile)->jenis_kelamin;
        })->filter()->countBy()->toArray();

        // Agama (dari profile)
        $agama = $pegawaiList->map(function($p) {
            return optional($p->profile)->agama_id;
        })->filter()->countBy()->toArray();

        // Pendidikan Tertinggi (dari profile)
        $pendidikanTertinggi = $pegawaiList->map(function($p) {
            return optional($p->profile)->pendidikan_id;
        })->filter()->countBy()->toArray();

        // Status Kawin (dari profile)
        $statusKawin = $pegawaiList->map(function($p) {
            return optional($p->profile)->status_kawin_id;
        })->filter()->countBy()->toArray();

        // Usia (dari profile)
        $usiaData = $pegawaiList->map(function($p) {
            $tanggalLahir = optional($p->profile)->tanggal_lahir;
            if ($tanggalLahir) {
                return now()->diffInYears($tanggalLahir);
            }
            return null;
        })->filter();

        $usia = [
            '20-30_tahun' => $usiaData->filter(function($age) {
                return $age >= 20 && $age <= 30;
            })->count(),
            '31-40_tahun' => $usiaData->filter(function($age) {
                return $age >= 31 && $age <= 40;
            })->count(),
            '41-50_tahun' => $usiaData->filter(function($age) {
                return $age >= 41 && $age <= 50;
            })->count(),
            '51-60_tahun' => $usiaData->filter(function($age) {
                return $age >= 51 && $age <= 60;
            })->count(),
            '60+_tahun' => $usiaData->filter(function($age) {
                return $age > 60;
            })->count(),
        ];

        // Masa Kerja (dari TMT CPNS di profile)
        $masaKerjaData = $pegawaiList->map(function($p) {
            $tmtCpns = optional($p->profile)->tmt_cpns;
            if ($tmtCpns) {
                return now()->diffInYears($tmtCpns);
            }
            return null;
        })->filter();

        $masaKerja = [
            '0-5_tahun' => $masaKerjaData->filter(function($tahun) {
                return $tahun >= 0 && $tahun <= 5;
            })->count(),
            '6-10_tahun' => $masaKerjaData->filter(function($tahun) {
                return $tahun >= 6 && $tahun <= 10;
            })->count(),
            '11-20_tahun' => $masaKerjaData->filter(function($tahun) {
                return $tahun >= 11 && $tahun <= 20;
            })->count(),
            '21+_tahun' => $masaKerjaData->filter(function($tahun) {
                return $tahun > 20;
            })->count(),
        ];

        return [
            'jenis_pegawai' => $jenisPegawai,
            'status_kepegawaian' => $statusKepegawaian,
            'golongan' => $golongan,
            'jenis_kelamin' => $jenisKelamin,
            'agama' => $agama,
            'pendidikan_tertinggi' => $pendidikanTertinggi,
            'usia' => $usia,
            'masa_kerja' => $masaKerja,
            'status_kawin' => $statusKawin,
        ];
    }

    /**
     * ==================================================
     * GET JABATAN STATISTICS
     * ==================================================
     */
    private function getJabatanStatistics($unitKerjaId = null, $startDate = null, $endDate = null)
    {
        $query = RiwayatJabatan::query();

        // Apply unit kerja filter
        if ($unitKerjaId) {
            $query->where('unit_kerja_id', $unitKerjaId);
        }

        // Apply date filter
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $riwayatJabatanList = $query->get();

        // Total riwayat
        $totalRiwayat = $riwayatJabatanList->count();

        // Jabatan aktif vs non-aktif
        $jabatanAktif = $riwayatJabatanList->where('is_aktif', true)->count();
        $jabatanNonAktif = $riwayatJabatanList->where('is_aktif', false)->count();

        // Diperbantukan
        $diperbantukan = $riwayatJabatanList->where('is_diperbantukan', true)->count();

        // Per jabatan
        $perJabatan = $riwayatJabatanList->groupBy('jabatan_id')
            ->map(function($group) {
                return $group->count();
            })
            ->toArray();

        // Per unit kerja
        $perUnitKerja = $riwayatJabatanList->groupBy('unit_kerja_id')
            ->map(function($group) {
                return $group->count();
            })
            ->toArray();

        // Dokumen terupload
        $dokumenTerupload = DB::table('dokumen_jabatan')
            ->whereNull('deleted_at')
            ->when($unitKerjaId, function($q) use ($unitKerjaId) {
                $q->whereIn('riwayat_jabatan_id', function($sub) use ($unitKerjaId) {
                    $sub->select('id')
                        ->from('riwayat_jabatan')
                        ->where('unit_kerja_id', $unitKerjaId);
                });
            })
            ->count();

        // Dokumen per tipe
        $dokumenPerTipe = DB::table('dokumen_jabatan')
            ->join('tipe_dokumen', 'dokumen_jabatan.tipe_dokumen_id', '=', 'tipe_dokumen.id')
            ->whereNull('dokumen_jabatan.deleted_at')
            ->select('tipe_dokumen.id', 'tipe_dokumen.nama_tipe', DB::raw('count(*) as total'))
            ->groupBy('tipe_dokumen.id', 'tipe_dokumen.nama_tipe')
            ->when($unitKerjaId, function($q) use ($unitKerjaId) {
                $q->whereIn('dokumen_jabatan.riwayat_jabatan_id', function($sub) use ($unitKerjaId) {
                    $sub->select('id')
                        ->from('riwayat_jabatan')
                        ->where('unit_kerja_id', $unitKerjaId);
                });
            })
            ->get()
            ->pluck('total', 'id')
            ->toArray();

        return [
            'total_riwayat' => $totalRiwayat,
            'aktif' => $jabatanAktif,
            'non_aktif' => $jabatanNonAktif,
            'diperbantukan' => $diperbantukan,
            'per_jabatan' => $perJabatan,
            'per_unit_kerja' => $perUnitKerja,
            'dokumen_terupload' => $dokumenTerupload,
            'dokumen_per_tipe' => $dokumenPerTipe,
        ];
    }

    /**
     * ==================================================
     * GET PENDIDIKAN STATISTICS
     * ==================================================
     */
    private function getPendidikanStatistics($unitKerjaId = null, $startDate = null, $endDate = null)
    {
        $query = RiwayatPendidikan::query();

        // Apply unit kerja filter (via profile)
        if ($unitKerjaId) {
            $query->whereHas('profile.pegawai', function($q) use ($unitKerjaId) {
                $q->where('unit_kerja_id', $unitKerjaId);
            });
        }

        // Apply date filter
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $riwayatPendidikanList = $query->get();

        // Total riwayat
        $totalRiwayat = $riwayatPendidikanList->count();

        // Per jenjang pendidikan
        $perJenjang = $riwayatPendidikanList->groupBy('pendidikan_id')
            ->map(function($group) {
                return $group->count();
            })
            ->toArray();

        // Rata-rata riwayat per pegawai
        $totalPegawaiQuery = Profile::query();
        if ($unitKerjaId) {
            $totalPegawaiQuery->whereHas('pegawai', function($q) use ($unitKerjaId) {
                $q->where('unit_kerja_id', $unitKerjaId);
            });
        }
        $totalPegawai = $totalPegawaiQuery->count();

        $rataRataPerPegawai = $totalPegawai > 0 ? round($totalRiwayat / $totalPegawai, 2) : 0;

        // Top 5 institusi
        $topInstitusi = $riwayatPendidikanList->groupBy('nama_institusi')
            ->map(function($group) {
                return $group->count();
            })
            ->sortDesc()
            ->take(5)
            ->toArray();

        // Dokumen terupload
        $dokumenTerupload = DB::table('dokumen_pendidikan')
            ->whereNull('deleted_at')
            ->when($unitKerjaId, function($q) use ($unitKerjaId) {
                $q->whereIn('riwayat_pendidikan_id', function($sub) use ($unitKerjaId) {
                    $sub->select('id')
                        ->from('riwayat_pendidikan')
                        ->whereHas('profile.pegawai', function($q2) use ($unitKerjaId) {
                            $q2->where('unit_kerja_id', $unitKerjaId);
                        });
                });
            })
            ->count();

        // Dokumen per tipe
        $dokumenPerTipe = DB::table('dokumen_pendidikan')
            ->join('tipe_dokumen', 'dokumen_pendidikan.tipe_dokumen_id', '=', 'tipe_dokumen.id')
            ->whereNull('dokumen_pendidikan.deleted_at')
            ->select('tipe_dokumen.id', 'tipe_dokumen.nama_tipe', DB::raw('count(*) as total'))
            ->groupBy('tipe_dokumen.id', 'tipe_dokumen.nama_tipe')
            ->when($unitKerjaId, function($q) use ($unitKerjaId) {
                $q->whereIn('dokumen_pendidikan.riwayat_pendidikan_id', function($sub) use ($unitKerjaId) {
                    $sub->select('id')
                        ->from('riwayat_pendidikan')
                        ->whereHas('profile.pegawai', function($q2) use ($unitKerjaId) {
                            $q2->where('unit_kerja_id', $unitKerjaId);
                        });
                });
            })
            ->get()
            ->pluck('total', 'id')
            ->toArray();

        return [
            'total_riwayat' => $totalRiwayat,
            'per_jenjang' => $perJenjang,
            'rata_rata_per_pegawai' => $rataRataPerPegawai,
            'top_institusi' => $topInstitusi,
            'dokumen_terupload' => $dokumenTerupload,
            'dokumen_per_tipe' => $dokumenPerTipe,
        ];
    }

    /**
     * ==================================================
     * GET KELUARGA STATISTICS
     * ==================================================
     */
    private function getKeluargaStatistics($unitKerjaId = null, $startDate = null, $endDate = null)
    {
        $query = Keluarga::query();

        // Apply unit kerja filter (via profile)
        if ($unitKerjaId) {
            $query->whereHas('profile.pegawai', function($q) use ($unitKerjaId) {
                $q->where('unit_kerja_id', $unitKerjaId);
            });
        }

        // Apply date filter
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $keluargaList = $query->get();

        // Total anggota keluarga
        $totalAnggota = $keluargaList->count();

        // Total pegawai yang punya data keluarga
        $totalPegawai = $keluargaList->pluck('profile_id')->unique()->count();

        // Rata-rata anggota per pegawai
        $rataRataPerPegawai = $totalPegawai > 0 ? round($totalAnggota / $totalPegawai, 2) : 0;

        // Hubungan
        $hubungan = $keluargaList->groupBy('hubungan')
            ->map(function($group) {
                return $group->count();
            })
            ->toArray();

        // Anak (berdasarkan hubungan dan status anak)
        $anak = $keluargaList->where('hubungan', 'anak')->groupBy('status_anak')
            ->map(function($group) {
                return $group->count();
            })
            ->toArray();

        // Tertanggung
        $tertanggung = $keluargaList->groupBy('tertanggung')
            ->map(function($group) {
                return $group->count();
            })
            ->toArray();

        return [
            'total_anggota' => $totalAnggota,
            'total_pegawai' => $totalPegawai,
            'rata_rata_per_pegawai' => $rataRataPerPegawai,
            'hubungan' => $hubungan,
            'anak' => $anak,
            'tertanggung' => [
                'ya' => $tertanggung[true] ?? 0,
                'tidak' => $tertanggung[false] ?? 0,
            ],
        ];
    }

    /**
     * ==================================================
     * GET UNIT KERJA STATISTICS (DIPERBAIKI - TANPA RELASI pegawai())
     * ==================================================
     */
    private function getUnitKerjaStatistics($unitKerjaId = null)
    {
        // Ambil semua unit kerja
        $query = UnitKerja::query();
        if ($unitKerjaId) {
            $query->where('id', $unitKerjaId);
        }
        $unitKerjaList = $query->get();

        // Hitung jumlah pegawai per unit kerja (tanpa relasi pegawai())
        $pegawaiPerUnitKerja = Pegawai::select('unit_kerja_id', DB::raw('COUNT(*) as total'))
            ->groupBy('unit_kerja_id')
            ->pluck('total', 'unit_kerja_id')
            ->toArray();

        // Hitung jumlah admin per unit kerja
        $adminPerUnitKerja = ManajemenAdmin::select('unit_kerja_id', DB::raw('COUNT(*) as total'))
            ->whereNull('deleted_at')
            ->groupBy('unit_kerja_id')
            ->pluck('total', 'unit_kerja_id')
            ->toArray();

        // Total unit kerja
        $totalUnitKerja = $unitKerjaList->count();

        // Per jenis unit
        $perJenisUnit = $unitKerjaList->groupBy('jenis_unit')
            ->map(function($group) {
                return $group->count();
            })
            ->toArray();

        // Hirarki level (sederhana berdasarkan parent_id)
        $hirarki = [
            'level_1' => $unitKerjaList->whereNull('parent_id')->count(),
            'level_2' => $unitKerjaList->whereNotNull('parent_id')->count(),
        ];

        // Unit kerja dengan pegawai & admin
        $unitKerjaPegawai = $unitKerjaList->map(function($unit) use ($pegawaiPerUnitKerja, $adminPerUnitKerja) {
            return [
                'id' => $unit->id,
                'nama_unit' => $unit->nama_unit,
                'jenis_unit' => $unit->jenis_unit,
                'parent_id' => $unit->parent_id,
                'parent_nama' => optional($unit->parent)->nama_unit,
                'total_pegawai' => $pegawaiPerUnitKerja[$unit->id] ?? 0,
                'total_admin' => $adminPerUnitKerja[$unit->id] ?? 0,
            ];
        })->toArray();

        return [
            'total_unit_kerja' => $totalUnitKerja,
            'per_jenis_unit' => $perJenisUnit,
            'hirarki' => $hirarki,
            'unit_kerja_pegawai' => $unitKerjaPegawai,
        ];
    }

    /**
     * ==================================================
     * GET ADMIN STATISTICS
     * ==================================================
     */
    private function getAdminStatistics($unitKerjaId = null)
    {
        $query = ManajemenAdmin::query()->with('user', 'role', 'unitKerja');

        if ($unitKerjaId) {
            $query->where('unit_kerja_id', $unitKerjaId);
        }

        $adminList = $query->get();

        // Total admin
        $totalAdmin = $adminList->count();

        // Admin aktif (berdasarkan user is_active)
        $adminAktif = $adminList->filter(function($admin) {
            return optional($admin->user)->is_active === true;
        })->count();

        // Admin non-aktif
        $adminNonAktif = $adminList->filter(function($admin) {
            return optional($admin->user)->is_active === false;
        })->count();

        // Per unit kerja
        $perUnitKerja = $adminList->groupBy('unit_kerja_id')
            ->map(function($group) {
                return [
                    'unit_kerja_id' => $group->first()->unit_kerja_id,
                    'nama_unit' => optional($group->first()->unitKerja)->nama_unit,
                    'total_admin' => $group->count(),
                ];
            })
            ->values()
            ->toArray();

        return [
            'total' => $totalAdmin,
            'aktif' => $adminAktif,
            'non_aktif' => $adminNonAktif,
            'per_unit_kerja' => $perUnitKerja,
        ];
    }

    /**
     * ==================================================
     * GET AKTIVITAS TERBARU (FIXED - No getKey() error)
     * ==================================================
     */
    private function getAktivitasTerbaru($unitKerjaId = null, $limit = 10)
    {
        // Riwayat pendidikan terbaru
        $riwayatPendidikan = RiwayatPendidikan::with('profile', 'pendidikan')
            ->when($unitKerjaId, function($q) use ($unitKerjaId) {
                $q->whereHas('profile.pegawai', function($sub) use ($unitKerjaId) {
                    $sub->where('unit_kerja_id', $unitKerjaId);
                });
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function($item) {
                return [
                    'type' => 'riwayat_pendidikan_baru',
                    'icon' => 'graduation-cap',
                    'title' => 'Riwayat Pendidikan Baru',
                    'description' => optional($item->profile)->nama_lengkap . ' - ' . optional($item->pendidikan)->nama_jenjang . ' - ' . $item->nama_institusi,
                    'created_at' => $item->created_at->format('Y-m-d H:i:s'),
                ];
            })
            ->toArray(); // Konversi ke array PHP biasa

        // Riwayat jabatan terbaru
        $riwayatJabatan = RiwayatJabatan::with(['profile', 'jabatan', 'unitKerja'])
            ->when($unitKerjaId, function($q) use ($unitKerjaId) {
                $q->where('unit_kerja_id', $unitKerjaId);
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function($item) {
                return [
                    'type' => 'riwayat_jabatan_baru',
                    'icon' => 'briefcase',
                    'title' => 'Riwayat Jabatan Baru',
                    'description' => optional($item->profile)->nama_lengkap . ' - ' . optional($item->jabatan)->nama_jabatan . ' - ' . optional($item->unitKerja)->nama_unit,
                    'created_at' => $item->created_at->format('Y-m-d H:i:s'),
                ];
            })
            ->toArray(); // Konversi ke array PHP biasa

        // Pegawai baru
        $pegawaiBaru = Profile::with('pegawai.unitKerja')
            ->when($unitKerjaId, function($q) use ($unitKerjaId) {
                $q->whereHas('pegawai', function($sub) use ($unitKerjaId) {
                    $sub->where('unit_kerja_id', $unitKerjaId);
                });
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function($item) {
                return [
                    'type' => 'pegawai_baru',
                    'icon' => 'user-plus',
                    'title' => 'Pegawai Baru',
                    'description' => $item->nama_lengkap . ' (' . optional(optional($item->pegawai)->unitKerja)->nama_unit . ')',
                    'created_at' => $item->created_at->format('Y-m-d H:i:s'),
                ];
            })
            ->toArray(); // Konversi ke array PHP biasa

        // Gabung semua aktivitas menggunakan array_merge (aman dari error getKey)
        $allActivities = array_merge($riwayatPendidikan, $riwayatJabatan, $pegawaiBaru);

        // Sort descending berdasarkan created_at
        usort($allActivities, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });

        // Ambil sesuai limit
        return array_slice($allActivities, 0, $limit);
    }

    /**
     * ==================================================
     * GET CHART DATA (DIPERBAIKI - TANPA RELASI pegawai())
     * ==================================================
     */
    private function getChartData($unitKerjaId = null)
    {
        // Chart: Distribusi Pegawai per Golongan
        $queryGolongan = Pegawai::query()->with('golongan');
        if ($unitKerjaId) {
            $queryGolongan->where('unit_kerja_id', $unitKerjaId);
        }
        $pegawaiPerGolongan = $queryGolongan->get()
            ->groupBy('golongan_id')
            ->map(function($group, $golonganId) {
                $golongan = $group->first()->golongan;
                return [
                    'label' => optional($golongan)->nama_golongan ?? 'Unknown',
                    'value' => $group->count(),
                ];
            })
            ->values()
            ->toArray();

        // Chart: Distribusi Pegawai per Jenis Kelamin
        $queryJenisKelamin = Pegawai::query()->with('profile');
        if ($unitKerjaId) {
            $queryJenisKelamin->where('unit_kerja_id', $unitKerjaId);
        }
        $pegawaiList = $queryJenisKelamin->get();
        $pegawaiPerJenisKelamin = $pegawaiList->map(function($p) {
                return optional($p->profile)->jenis_kelamin;
            })
            ->filter()
            ->countBy()
            ->map(function($count, $jenis) {
                return [
                    'label' => $jenis === 'L' ? 'Laki-laki' : 'Perempuan',
                    'value' => $count,
                ];
            })
            ->values()
            ->toArray();

        // Chart: Distribusi Pegawai per Pendidikan
        $queryPendidikan = Pegawai::query()->with('profile.pendidikan');
        if ($unitKerjaId) {
            $queryPendidikan->where('unit_kerja_id', $unitKerjaId);
        }
        $pegawaiPerPendidikan = $queryPendidikan->get()
            ->map(function($p) {
                return optional($p->profile)->pendidikan;
            })
            ->filter()
            ->groupBy('id')
            ->map(function($group, $id) {
                $pendidikan = $group->first();
                return [
                    'label' => $pendidikan->nama_jenjang,
                    'value' => $group->count(),
                ];
            })
            ->values()
            ->toArray();

        // Chart: Jabatan Aktif per Unit Kerja
        $jabatanAktifQuery = RiwayatJabatan::query()
            ->with('unitKerja')
            ->where('is_aktif', true);
        if ($unitKerjaId) {
            $jabatanAktifQuery->where('unit_kerja_id', $unitKerjaId);
        }
        $jabatanAktifPerUnitKerja = $jabatanAktifQuery->get()
            ->groupBy('unit_kerja_id')
            ->map(function($group, $unitKerjaId) {
                $unitKerja = $group->first()->unitKerja;
                return [
                    'label' => optional($unitKerja)->nama_unit ?? 'Unknown',
                    'value' => $group->count(),
                ];
            })
            ->values()
            ->toArray();

        return [
            'pegawai_per_golongan' => $pegawaiPerGolongan,
            'pegawai_per_jenis_kelamin' => $pegawaiPerJenisKelamin,
            'pegawai_per_pendidikan' => $pegawaiPerPendidikan,
            'jabatan_aktif_per_unit_kerja' => $jabatanAktifPerUnitKerja,
        ];
    }
}