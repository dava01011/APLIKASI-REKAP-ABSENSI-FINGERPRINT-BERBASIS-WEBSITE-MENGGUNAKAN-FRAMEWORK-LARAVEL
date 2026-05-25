<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\JamBelajar;
use Carbon\Carbon;

class FingerprintController extends Controller
{

    //  TRIGGER ENROLL DARI WEB ADMIN

    public function triggerEnroll(Request $request)
    {
        try {
            $userId = $request->input('user_id');
            Log::info('=== TRIGGER ENROLL ===', ['user_id' => $userId]);

            if (!$userId) {
                activity('fingerprint')
                    ->causedBy(auth()->user())
                    ->withProperties(['action' => 'trigger_enroll_failed', 'reason' => 'user_id_missing'])
                    ->log('Gagal trigger enroll: User ID tidak ditemukan');

                return response()->json([
                    'status' => 'error',
                    'message' => 'User ID tidak ditemukan'
                ], 400);
            }

            $user = User::find($userId);

            if (!$user) {
                activity('fingerprint')
                    ->causedBy(auth()->user())
                    ->withProperties(['action' => 'trigger_enroll_failed', 'user_id' => $userId, 'reason' => 'user_not_found'])
                    ->log("Gagal trigger enroll: User ID {$userId} tidak ditemukan");

                return response()->json([
                    'status' => 'error',
                    'message' => 'User tidak ditemukan'
                ], 404);
            }

            if ($user->is_enrolled) {
                activity('fingerprint')
                    ->performedOn($user)
                    ->causedBy(auth()->user())
                    ->withProperties([
                        'action' => 'trigger_enroll_failed',
                        'reason' => 'already_enrolled',
                        'user' => $user->nama,
                        'fingerprint_id' => $user->fingerprint_id
                    ])
                    ->log("Gagal trigger enroll: {$user->nama} sudah enrolled (FP ID: {$user->fingerprint_id})");

                return response()->json([
                    'status' => 'error',
                    'message' => 'User sudah enrolled sebelumnya'
                ], 400);
            }

            $nextFingerprintId = (User::max('fingerprint_id') ?? 0) + 1;

            $user->fingerprint_id = $nextFingerprintId;
            $user->enroll_flag = true;
            $user->save();

            DB::table('fingerprint_status')->updateOrInsert(
                ['id' => 1],
                [
                    'enroll' => true,
                    'id_user' => $userId,
                    'name' => $user->nama,
                    'fingerprint_id' => $nextFingerprintId,
                    'updated_at' => now()
                ]
            );

            cache()->put('fingerprint_realtime_status', [
                'type' => 'enroll_start',
                'message' => "Mode enroll aktif untuk {$user->nama}",
                'data' => [
                    'user_id' => $userId,
                    'fingerprint_id' => $nextFingerprintId,
                    'name' => $user->nama,
                    'kelas' => $user->kelas->nama_kelas ?? '-'
                ],
                'timestamp' => now()->timestamp
            ], now()->addSeconds(30));

            activity('fingerprint')
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->withProperties([
                    'action' => 'trigger_enroll',
                    'user_id' => $userId,
                    'user_name' => $user->nama,
                    'fingerprint_id' => $nextFingerprintId,
                    'status' => 'pending'
                ])
                ->log("Memulai proses enroll untuk {$user->nama} (FP ID: {$nextFingerprintId})");

            Log::info('=== ENROLL TRIGGERED ===', [
                'user_id' => $userId,
                'fingerprint_id' => $nextFingerprintId
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Proses enroll dimulai',
                'data' => [
                    'user_id' => $userId,
                    'fingerprint_id' => $nextFingerprintId,
                    'name' => $user->nama
                ]
            ]);

        } catch (\Exception $e) {
            activity('fingerprint')
                ->causedBy(auth()->user())
                ->withProperties([
                    'action' => 'trigger_enroll_error',
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ])
                ->log('Error saat trigger enroll: ' . $e->getMessage());

            Log::error('=== TRIGGER ENROLL ERROR ===', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ESP32 CEK ENROLL
     */
    public function checkEnroll()
    {
        try {
            $status = DB::table('fingerprint_status')->where('id', 1)->first();

            $response = [
                'enroll' => $status->enroll ?? false,
                'user_id' => $status->id_user ?? null,
                'name' => $status->name ?? null,
                'fingerprint_id' => $status->fingerprint_id ?? null
            ];

            if ($response['enroll']) {
                Log::info('=== CHECK ENROLL ACTIVE ===', $response);
            }

            return response()->json($response);

        } catch (\Exception $e) {
            Log::error('=== CHECK ENROLL ERROR ===', ['error' => $e->getMessage()]);

            return response()->json([
                'enroll' => false,
                'user_id' => null,
                'name' => null,
                'fingerprint_id' => null
            ]);
        }
    }

    /**
     * ESP32 KONFIRMASI ENROLL BERHASIL
     */
    public function completeEnroll(Request $request)
    {
        try {
            $fingerprintId = $request->input('fingerprint_id');
            $userId = $request->input('user_id');
            $success = $request->input('success', true);

            Log::info('=== COMPLETE ENROLL ===', [
                'user_id' => $userId,
                'fingerprint_id' => $fingerprintId,
                'success' => $success
            ]);

            if (!$fingerprintId || !$userId) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'fingerprint_id dan user_id wajib dikirim'
                ], 400);
            }

            $user = User::find($userId);

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User tidak ditemukan'
                ], 404);
            }

            if ($success) {
                $user->fingerprint_id = $fingerprintId;
                $user->is_enrolled = true;
                $user->enroll_flag = false;
                $user->updated_at = now();
                $user->save();

                DB::table('fingerprint_status')->where('id', 1)->update([
                    'enroll' => false,
                    'id_user' => null,
                    'name' => null,
                    'fingerprint_id' => null,
                    'updated_at' => now()
                ]);

                cache()->put('fingerprint_realtime_status', [
                    'type' => 'enroll_success',
                    'message' => "✅ Enroll berhasil: {$user->nama}",
                    'data' => [
                        'user_id' => $userId,
                        'name' => $user->nama,
                        'fingerprint_id' => $fingerprintId,
                        'kelas' => $user->kelas->nama_kelas ?? '-',
                        'completed_at' => now()->format('H:i:s')
                    ],
                    'timestamp' => now()->timestamp
                ], now()->addSeconds(30));

                activity('fingerprint')
                    ->performedOn($user)
                    ->causedBy($user)
                    ->withProperties([
                        'action' => 'enroll_completed',
                        'user_id' => $userId,
                        'user_name' => $user->nama,
                        'fingerprint_id' => $fingerprintId,
                        'kelas' => $user->kelas->nama_kelas ?? '-',
                        'status' => 'success'
                    ])
                    ->log("✓ Enroll berhasil: {$user->nama} (FP ID: {$fingerprintId}) - Kelas: " . ($user->kelas->nama_kelas ?? '-'));

                Log::info('=== ENROLL SUCCESS ===', ['user_id' => $userId]);

                return response()->json([
                    'status' => 'success',
                    'message' => "Fingerprint {$user->nama} berhasil disimpan",
                    'data' => [
                        'user_id' => $userId,
                        'name' => $user->nama,
                        'fingerprint_id' => $fingerprintId,
                        'kelas' => $user->kelas->nama_kelas ?? '-'
                    ]
                ]);
            } else {
                $user->enroll_flag = false;
                $user->save();

                DB::table('fingerprint_status')->where('id', 1)->update([
                    'enroll' => false,
                    'id_user' => null,
                    'name' => null,
                    'fingerprint_id' => null,
                    'updated_at' => now()
                ]);

                cache()->put('fingerprint_realtime_status', [
                    'type' => 'enroll_fail',
                    'message' => "❌ Enroll gagal untuk {$user->nama}",
                    'data' => [
                        'user_id' => $userId,
                        'name' => $user->nama,
                        'reason' => 'ESP32 enroll failed'
                    ],
                    'timestamp' => now()->timestamp
                ], now()->addSeconds(30));

                activity('fingerprint')
                    ->performedOn($user)
                    ->causedBy($user)
                    ->withProperties([
                        'action' => 'enroll_failed',
                        'user_id' => $userId,
                        'user_name' => $user->nama,
                        'fingerprint_id' => $fingerprintId,
                        'reason' => 'ESP32 enroll failed'
                    ])
                    ->log("✗ Enroll gagal: {$user->nama} (FP ID: {$fingerprintId})");

                Log::warning('=== ENROLL FAILED ===', ['user_id' => $userId]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'Enroll gagal di ESP32'
                ], 400);
            }

        } catch (\Exception $e) {
            activity('fingerprint')
                ->withProperties([
                    'action' => 'complete_enroll_error',
                    'user_id' => $userId ?? null,
                    'fingerprint_id' => $fingerprintId ?? null,
                    'error' => $e->getMessage()
                ])
                ->log('Error saat complete enroll: ' . $e->getMessage());

            Log::error('=== COMPLETE ENROLL ERROR ===', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ⭐ ABSENSI (SCAN FINGERPRINT) - FIXED VERSION
     */
    public function attendance(Request $request)
    {
        try {
            $fingerprintId = $request->input('fingerprint_id');
            $status = $request->input('status', 'hadir');

            Log::info('=== ATTENDANCE REQUEST ===', [
                'fingerprint_id' => $fingerprintId,
                'status' => $status
            ]);

            if (!$fingerprintId) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'fingerprint_id wajib dikirim'
                ], 400);
            }

            $user = User::where('fingerprint_id', $fingerprintId)
                ->where('is_enrolled', true)
                ->first();

            if (!$user) {
                cache()->put('fingerprint_realtime_status', [
                    'type' => 'attendance_fail',
                    'message' => "❌ Fingerprint ID {$fingerprintId} tidak terdaftar",
                    'data' => [
                        'fingerprint_id' => $fingerprintId
                    ],
                    'timestamp' => now()->timestamp
                ], now()->addSeconds(30));

                activity('presensi')
                    ->withProperties([
                        'action' => 'attendance_failed',
                        'fingerprint_id' => $fingerprintId,
                        'reason' => 'not_registered'
                    ])
                    ->log("Absensi gagal: Fingerprint ID {$fingerprintId} tidak terdaftar");

                Log::warning('=== FINGERPRINT NOT FOUND ===', [
                    'fingerprint_id' => $fingerprintId
                ]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'Fingerprint tidak terdaftar'
                ], 404);
            }

            $today = date('Y-m-d');
            $presensi = DB::table('presensi')
                ->where('tanggal', $today)
                ->first();

            if (!$presensi) {
                activity('presensi')
                    ->withProperties([
                        'action' => 'attendance_failed',
                        'user_id' => $user->id,
                        'user_name' => $user->nama,
                        'date' => $today,
                        'reason' => 'presensi_not_created'
                    ])
                    ->log("Absensi gagal untuk {$user->nama}: Presensi tanggal {$today} belum dibuat");

                Log::warning('=== PRESENSI BELUM DIBUAT ===', ['tanggal' => $today]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'Presensi hari ini belum dibuat oleh admin'
                ], 404);
            }

            $detailPresensi = DB::table('detail_presensi')
                ->where('presensi_id', $presensi->id)
                ->where('user_id', $user->id)
                ->first();

            if (!$detailPresensi) {
                Log::warning('=== DETAIL PRESENSI NOT FOUND ===', [
                    'presensi_id' => $presensi->id,
                    'user_id' => $user->id
                ]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'Data presensi siswa tidak ditemukan'
                ], 404);
            }

            $updateData = [
                'status' => $status,
                'updated_at' => now()
            ];

            $currentTime = now()->format('H:i:s');
            $waktuType = '';
            $waktuValue = '';

            // ⭐ PERBAIKAN: Gunakan Carbon yang sudah di-import
            $hariIni = Carbon::now()->locale('id')->isoFormat('dddd');
            $jamBelajar = JamBelajar::where('hari', $hariIni)->first();

            // Jika belum ada jam masuk -> ABSEN MASUK
            if (is_null($detailPresensi->jam_masuk) || empty($detailPresensi->jam_masuk)) {
                $updateData['jam_masuk'] = $currentTime;
                $waktuType = 'Masuk';
                $waktuValue = $currentTime;
            }
            // Jika sudah ada jam masuk tapi belum ada jam pulang -> CEK JARAK WAKTU
            elseif (!is_null($detailPresensi->jam_masuk) && (is_null($detailPresensi->jam_pulang) || empty($detailPresensi->jam_pulang))) {

                // Pastikan data jam belajar untuk hari ini ada
                if (!$jamBelajar) {
                    Log::warning('=== JAM BELAJAR NOT FOUND ===', ['hari' => $hariIni]);
                    return response()->json([
                        'status' => 'error',
                        'message' => "Jam belajar untuk hari {$hariIni} belum diatur oleh admin."
                    ], 404);
                }

                $jamPulangResmi = strtotime($jamBelajar->jam_pulang);
                $jamSekarang = strtotime($currentTime);

                // Jika waktu sekarang masih sebelum jam pulang resmi
                if ($jamSekarang < $jamPulangResmi) {
                    $selisihMenit = ceil(($jamPulangResmi - $jamSekarang) / 60);
                    $jamTersisa = floor($selisihMenit / 60);
                    $menitTersisa = $selisihMenit % 60;

                    $sisaWaktuText = $jamTersisa > 0
                        ? "{$jamTersisa} jam {$menitTersisa} menit"
                        : "{$menitTersisa} menit";

                    // SET CACHE UNTUK NOTIFIKASI REALTIME
                    cache()->put('fingerprint_realtime_status', [
                        'type' => 'attendance_wait',
                        'message' => "⏱️ Belum waktunya absen pulang. Waktu pulang resmi: " . date('H:i', $jamPulangResmi),
                        'data' => [
                            'user_id' => $user->id,
                            'name' => $user->nama,
                            'kelas' => $user->kelas->nama_kelas ?? '-',
                            'jam_masuk' => $detailPresensi->jam_masuk,
                            'jam_pulang_resmi' => date('H:i', $jamPulangResmi),
                            'jadwal_pulang' => $jamBelajar->jam_pulang,
                            'sisa_waktu' => $sisaWaktuText
                        ],
                        'timestamp' => now()->timestamp
                    ], now()->addSeconds(30));

                    Log::info('=== ATTENDANCE WAIT (SEBELUM JAM PULANG) ===', [
                        'user_id' => $user->id,
                        'nama' => $user->nama,
                        'jam_sekarang' => $currentTime,
                        'jam_pulang_resmi' => date('H:i', $jamPulangResmi),
                        'sisa_waktu' => $sisaWaktuText,
                        'cache_set' => true
                    ]);

                    // ⭐ RESPONSE ERROR UNTUK ESP32 - AGAR OLED TAMPIL ERROR
                    return response()->json([
                        'status' => 'error', // ← ESP32 akan deteksi ini sebagai error
                        'type' => 'attendance_wait',
                        'message' => 'Belum waktunya pulang. Jam pulang: ' . date('H:i', $jamPulangResmi),
                        'data' => [
                            'name' => $user->nama,
                            'kelas' => $user->kelas->nama_kelas ?? '-',
                            'jam_masuk' => $detailPresensi->jam_masuk,
                            'jadwal_pulang' => $jamBelajar->jam_pulang,
                            'jam_pulang_resmi' => $jamBelajar->jam_pulang,
                            'sisa_waktu' => $sisaWaktuText,
                            'error_message' => 'BELUM WAKTUNYA PULANG' // ← Untuk OLED ESP32
                        ],
                        'timestamp' => time(),
                    ], 403); // ← HTTP 403 Forbidden
                }

                // Jika sudah melewati jam pulang resmi, izinkan absen pulang
                $updateData['jam_pulang'] = $currentTime;
                $waktuType = 'Pulang';
                $waktuValue = $currentTime;
            }
            // Jika sudah ada jam masuk DAN jam pulang -> SUDAH ABSEN LENGKAP
            else {
                cache()->put('fingerprint_realtime_status', [
                    'type' => 'attendance_complete',
                    'message' => "ℹ️ {$user->nama} sudah absen lengkap hari ini",
                    'data' => [
                        'user_id' => $user->id,
                        'name' => $user->nama,
                        'fingerprint_id' => $user->fingerprint_id,
                        'kelas' => $user->kelas->nama_kelas ?? '-',
                        'jam_masuk' => date('H:i', strtotime($detailPresensi->jam_masuk)),
                        'jam_pulang' => date('H:i', strtotime($detailPresensi->jam_pulang))
                    ],
                    'timestamp' => now()->timestamp
                ], now()->addSeconds(30));

                Log::info('=== SUDAH ABSEN LENGKAP ===', [
                    'user_id' => $user->id,
                    'nama' => $user->nama,
                    'jam_masuk' => $detailPresensi->jam_masuk,
                    'jam_pulang' => $detailPresensi->jam_pulang
                ]);

                return response()->json([
                    'status' => 'info',
                    'message' => "Anda sudah absen lengkap hari ini.",
                    'data' => [
                        'user' => [
                            'id' => $user->id,
                            'name' => $user->nama,
                            'kelas' => $user->kelas->nama_kelas ?? '-'
                        ],
                        'jam_masuk' => date('H:i', strtotime($detailPresensi->jam_masuk)),
                        'jam_pulang' => date('H:i', strtotime($detailPresensi->jam_pulang))
                    ]
                ], 200);
            }

            // UPDATE DATABASE
            DB::table('detail_presensi')
                ->where('id', $detailPresensi->id)
                ->update($updateData);

            $detailPresensiUpdated = DB::table('detail_presensi')
                ->where('id', $detailPresensi->id)
                ->first();

            // SET REAL-TIME STATUS: SUCCESS
            cache()->put('fingerprint_realtime_status', [
                'type' => 'attendance_success',
                'message' => "✅ Absensi {$waktuType}: {$user->nama}",
                'data' => [
                    'user_id' => $user->id,
                    'name' => $user->nama,
                    'fingerprint_id' => $user->fingerprint_id,
                    'kelas' => $user->kelas->nama_kelas ?? '-',
                    'waktu_type' => $waktuType,
                    'waktu' => $waktuValue,
                    'jam_masuk' => $detailPresensiUpdated->jam_masuk,
                    'jam_pulang' => $detailPresensiUpdated->jam_pulang
                ],
                'timestamp' => now()->timestamp
            ], now()->addSeconds(30));

            activity('presensi')
                ->performedOn($user)
                ->causedBy($user)
                ->withProperties([
                    'action' => 'attendance',
                    'type' => $waktuType,
                    'fingerprint_id' => $fingerprintId,
                    'user_id' => $user->id,
                    'user_name' => $user->nama,
                    'kelas' => $user->kelas->nama_kelas ?? '-',
                    'waktu' => $waktuValue,
                    'status' => $status,
                    'tanggal' => $today,
                    'jam_masuk' => $detailPresensiUpdated->jam_masuk,
                    'jam_pulang' => $detailPresensiUpdated->jam_pulang
                ])
                ->log("✓ Absensi {$waktuType}: {$user->nama} ({$waktuValue}) - " . ($user->kelas->nama_kelas ?? '-'));

            Log::info('=== ATTENDANCE SUCCESS ===', [
                'user_id' => $user->id,
                'name' => $user->nama,
                'waktu_type' => $waktuType,
                'waktu' => $waktuValue
            ]);

            return response()->json([
                'status' => 'success',
                'message' => "Absensi {$waktuType} berhasil untuk {$user->nama}",
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->nama,
                        'fingerprint_id' => $user->fingerprint_id,
                        'kelas' => $user->kelas->nama_kelas ?? '-'
                    ],
                    'presensi' => [
                        'status' => $status,
                        'tanggal' => $today,
                        'waktu' => $waktuValue,
                        'waktu_type' => $waktuType,
                        'jam_masuk' => $detailPresensiUpdated->jam_masuk,
                        'jam_pulang' => $detailPresensiUpdated->jam_pulang
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            activity('presensi')
                ->withProperties([
                    'action' => 'attendance_error',
                    'fingerprint_id' => $fingerprintId ?? null,
                    'error' => $e->getMessage()
                ])
                ->log('Error saat absensi: ' . $e->getMessage());

            Log::error('=== ATTENDANCE ERROR ===', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ... method lainnya tetap sama (clearEnroll, triggerReset, dll) ...

    public function clearEnroll()
    {
        try {
            DB::table('fingerprint_status')->where('id', 1)->update([
                'enroll' => false,
                'id_user' => null,
                'name' => null,
                'fingerprint_id' => null,
                'updated_at' => now()
            ]);

            User::where('enroll_flag', true)
                ->where('is_enrolled', false)
                ->update(['enroll_flag' => false]);

            activity('fingerprint')
                ->causedBy(auth()->user())
                ->withProperties(['action' => 'clear_enroll'])
                ->log('Membersihkan status enroll yang tertunda');

            Log::info('=== ENROLL CLEARED ===');

            return response()->json([
                'status' => 'success',
                'message' => 'Status enroll berhasil direset'
            ]);

        } catch (\Exception $e) {
            Log::error('=== CLEAR ENROLL ERROR ===', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function triggerReset()
    {
        try {
            cache()->put('fingerprint_reset', true, now()->addMinutes(1));

            activity('fingerprint')
                ->causedBy(auth()->user())
                ->withProperties(['action' => 'trigger_reset'])
                ->log('Memicu reset database fingerprint ESP32');

            Log::info('=== RESET TRIGGERED ===');

            return response()->json([
                'status' => 'success',
                'message' => 'Reset akan dijalankan saat ESP32 cek berikutnya'
            ]);

        } catch (\Exception $e) {
            Log::error('=== TRIGGER RESET ERROR ===', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function resetCompleteSystem()
    {
        try {
            Log::info('=== RESET COMPLETE SYSTEM INITIATED ===');

            $affectedUsers = User::where('role', 'siswa')->count();
            $userList = User::where('role', 'siswa')
                ->where('is_enrolled', true)
                ->get()
                ->pluck('nama', 'id')
                ->toArray();

            User::where('role', 'siswa')->update([
                'fingerprint_id' => null,
                'is_enrolled' => false,
                'enroll_flag' => false,
                'updated_at' => now()
            ]);

            Log::info('Users reset', ['total' => $affectedUsers]);

            DB::table('fingerprint_status')->update([
                'enroll' => false,
                'id_user' => null,
                'name' => null,
                'fingerprint_id' => null,
                'updated_at' => now()
            ]);

            Log::info('Fingerprint status table reset');

            cache()->put('fingerprint_reset', true, now()->addMinutes(5));

            Log::info('ESP32 reset flag set');

            activity('fingerprint')
                ->causedBy(auth()->user())
                ->withProperties([
                    'action' => 'reset_complete_system',
                    'users_affected' => $affectedUsers,
                    'user_list' => $userList,
                    'timestamp' => now()->format('Y-m-d H:i:s')
                ])
                ->log("⚠ RESET SISTEM LENGKAP! {$affectedUsers} siswa di-reset. ESP32 akan reset sensor.");

            Log::info('=== RESET COMPLETE SYSTEM SUCCESS ===', [
                'users_affected' => $affectedUsers
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Reset berhasil! ESP32 akan reset sensor dalam 10 detik.',
                'data' => [
                    'users_reset' => $affectedUsers,
                    'esp32_will_reset' => true
                ]
            ]);

        } catch (\Exception $e) {
            activity('fingerprint')
                ->causedBy(auth()->user())
                ->withProperties([
                    'action' => 'reset_complete_system_error',
                    'error' => $e->getMessage()
                ])
                ->log('Error saat reset sistem: ' . $e->getMessage());

            Log::error('=== RESET COMPLETE SYSTEM ERROR ===', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Reset gagal: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkResetStatus()
    {
        $isResetting = cache()->get('fingerprint_reset', false);
        $lastReset = cache()->get('last_reset_time', null);

        return response()->json([
            'is_resetting' => $isResetting,
            'last_reset' => $lastReset,
            'message' => $isResetting ? 'Reset sedang berlangsung...' : 'Tidak ada reset'
        ]);
    }

    public function resetDatabase()
    {
        try {
            $shouldReset = cache()->get('fingerprint_reset', false);

            if ($shouldReset) {
                Log::info('=== ESP32 RESET DATABASE COMMAND ===');

                cache()->put('last_reset_time', now()->format('Y-m-d H:i:s'), now()->addHours(1));
                cache()->forget('fingerprint_reset');

                activity('fingerprint')
                    ->withProperties([
                        'action' => 'esp32_reset_database',
                        'timestamp' => now()->format('Y-m-d H:i:s')
                    ])
                    ->log('✓ ESP32 telah mereset database fingerprint sensor');

                return response()->json([
                    'reset' => true,
                    'message' => 'Reset ESP32 sensor now!',
                    'timestamp' => now()->format('Y-m-d H:i:s')
                ]);
            }

            return response()->json([
                'reset' => false,
                'message' => 'No reset requested'
            ]);

        } catch (\Exception $e) {
            Log::error('=== RESET DATABASE ERROR ===', ['error' => $e->getMessage()]);

            return response()->json([
                'reset' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getEnrollStatus()
    {
        try {
            $status = DB::table('fingerprint_status')->where('id', 1)->first();

            $recentlyCompleted = User::where('is_enrolled', true)
                ->where('updated_at', '>', now()->subSeconds(10))
                ->orderBy('updated_at', 'desc')
                ->first();

            $response = [
                'is_enrolling' => $status->enroll ?? false,
                'user_id' => $status->id_user ?? null,
                'name' => $status->name ?? null,
                'fingerprint_id' => $status->fingerprint_id ?? null,
            ];

            if ($recentlyCompleted) {
                $response['recently_completed'] = [
                    'user_id' => $recentlyCompleted->id,
                    'name' => $recentlyCompleted->nama,
                    'fingerprint_id' => $recentlyCompleted->fingerprint_id,
                    'kelas' => $recentlyCompleted->kelas->nama_kelas ?? '-',
                    'completed_at' => $recentlyCompleted->updated_at->format('Y-m-d H:i:s')
                ];
            }

            return response()->json($response);

        } catch (\Exception $e) {
            Log::error('=== GET ENROLL STATUS ERROR ===', ['error' => $e->getMessage()]);

            return response()->json([
                'is_enrolling' => false,
                'user_id' => null,
                'name' => null,
                'fingerprint_id' => null
            ]);
        }
    }

    public function getRealtimeStatus()
    {
        try {
            $status = cache()->get('fingerprint_realtime_status', [
                'type' => 'idle',
                'message' => 'Sistem siap',
                'data' => null,
                'timestamp' => now()->timestamp
            ]);

            if (isset($status['timestamp']) && (now()->timestamp - $status['timestamp']) > 10) {
                cache()->forget('fingerprint_realtime_status');
                $status = [
                    'type' => 'idle',
                    'message' => 'Sistem siap',
                    'data' => null,
                    'timestamp' => now()->timestamp
                ];
            }

            return response()->json($status);

        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'message' => 'Gagal mengambil status',
                'data' => null,
                'timestamp' => now()->timestamp
            ]);
        }
    }

    public function setRealtimeStatus(Request $request)
    {
        try {
            $type = $request->input('type');
            $message = $request->input('message');
            $data = $request->input('data');

            $status = [
                'type' => $type,
                'message' => $message,
                'data' => $data,
                'timestamp' => now()->timestamp
            ];

            cache()->put('fingerprint_realtime_status', $status, now()->addSeconds(30));

            Log::info('Realtime Status Updated', $status);

            return response()->json([
                'status' => 'success',
                'message' => 'Status updated'
            ]);

        } catch (\Exception $e) {
            Log::error('Set Realtime Status Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getEnrollProgress()
    {
        try {
            $status = DB::table('fingerprint_status')->where('id', 1)->first();

            $enrollData = [
                'is_enrolling' => $status->enroll ?? false,
                'user_id' => $status->id_user ?? null,
                'name' => $status->name ?? null,
                'fingerprint_id' => $status->fingerprint_id ?? null,
                'started_at' => null,
                'elapsed_time' => 0
            ];

            if ($enrollData['is_enrolling']) {
                $updatedAt = Carbon::parse($status->updated_at);
                $now = now();
                $enrollData['started_at'] = $updatedAt->format('H:i:s');
                $enrollData['elapsed_time'] = $now->diffInSeconds($updatedAt);

                if ($enrollData['elapsed_time'] > 120) {
                    DB::table('fingerprint_status')->where('id', 1)->update([
                        'enroll' => false,
                        'id_user' => null,
                        'name' => null,
                        'fingerprint_id' => null,
                        'updated_at' => now()
                    ]);

                    User::where('id', $status->id_user)
                        ->update(['enroll_flag' => false]);

                    $enrollData['is_enrolling'] = false;
                    $enrollData['timeout'] = true;
                }
            }

            return response()->json($enrollData);

        } catch (\Exception $e) {
            Log::error('Get Enroll Progress Error: ' . $e->getMessage());
            return response()->json([
                'is_enrolling' => false,
                'user_id' => null,
                'name' => null,
                'fingerprint_id' => null
            ]);
        }
    }

    public function cancelEnroll()
    {
        try {
            $status = DB::table('fingerprint_status')->where('id', 1)->first();

            if ($status && $status->enroll) {
                DB::table('fingerprint_status')->where('id', 1)->update([
                    'enroll' => false,
                    'id_user' => null,
                    'name' => null,
                    'fingerprint_id' => null,
                    'updated_at' => now()
                ]);

                if ($status->id_user) {
                    $user = User::find($status->id_user);
                    if ($user) {
                        $user->enroll_flag = false;
                        $user->save();

                        activity('fingerprint')
                            ->performedOn($user)
                            ->causedBy(auth()->user())
                            ->withProperties([
                                'action' => 'enroll_cancelled',
                                'user_id' => $status->id_user,
                                'user_name' => $status->name,
                                'fingerprint_id' => $status->fingerprint_id
                            ])
                            ->log("Enroll dibatalkan: {$status->name}");
                    }
                }

                Log::info('=== ENROLL CANCELLED ===');

                return response()->json([
                    'status' => 'success',
                    'message' => 'Proses enroll berhasil dibatalkan'
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Tidak ada proses enroll yang sedang berjalan'
            ], 400);

        } catch (\Exception $e) {
            Log::error('Cancel Enroll Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
