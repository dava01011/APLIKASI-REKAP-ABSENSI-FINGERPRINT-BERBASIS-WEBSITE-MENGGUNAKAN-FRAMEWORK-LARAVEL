<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Presensi;
use App\Models\DetailPresensi;

// API untuk enroll fingerprint
Route::post('/enroll', function (Request $request) {
    $userId = $request->input('user_id');

    $user = User::find($userId);
    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'User tidak ditemukan'
        ], 404);
    }

    // Balikin ke ESP32 untuk diproses enroll
    return response()->json([
        'status' => 'success',
        'message' => "Mulai proses enroll untuk {$user->name}",
        'enroll_id' => $user->id
    ]);
});

// API untuk absensi
Route::post('/fingerprint', function (Request $request) {
    $fingerId = $request->input('fingerprint_id');

    $user = User::find($fingerId);
    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'User tidak ditemukan'
        ], 404);
    }

    $presensi = Presensi::firstOrCreate(
        ['tanggal' => now()->toDateString()],
        ['keterangan' => 'Presensi otomatis']
    );

    $detail = DetailPresensi::firstOrCreate(
        ['presensi_id' => $presensi->id, 'user_id' => $user->id],
        ['status' => 'alpha']
    );

    if (is_null($detail->jam_masuk)) {
        $detail->update([
            'status' => 'hadir',
            'jam_masuk' => now()
        ]);
        $message = "Jam masuk dicatat untuk {$user->name}";
    } elseif (is_null($detail->jam_pulang)) {
        $detail->update([
            'jam_pulang' => now()
        ]);
        $message = "Jam pulang dicatat untuk {$user->name}";
    } else {
        $message = "{$user->name} sudah absen masuk & pulang.";
    }

    return response()->json([
        'status' => 'success',
        'message' => $message,
        'data' => $detail
    ]);
});



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
