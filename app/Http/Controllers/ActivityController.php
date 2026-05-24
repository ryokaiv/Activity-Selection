<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Mengembalikan tampilan antarmuka (View)
     */
    public function index()
    {
        // Akan memanggil file resources/views/activity-selection.blade.php
        return view('activity-selection');
    }

    /**
     * Memproses data dengan Algoritma Activity Selection (Greedy)
     */
    public function process(Request $request)
    {
        // Mengambil data array 'activities' yang dikirim dari Frontend (JavaScript)
        $activities = $request->input('activities', []);

        // Validasi jika data kosong
        if (empty($activities)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data aktivitas kosong'
            ], 400);
        }

        // TAHAP 1: Sorting (Pengurutan)
        // Mengurutkan array berdasarkan 'end' (waktu selesai) secara Ascending (kecil ke besar)
        usort($activities, function ($a, $b) {
            return $a['end'] <=> $b['end'];
        });

        $lastEndTime = 0;

        // TAHAP 2: Greedy Choice (Seleksi)
        foreach ($activities as &$act) {
            // Jika waktu mulai aktivitas ini >= waktu selesai aktivitas sebelumnya
            if ($act['start'] >= $lastEndTime) {
                $act['status'] = 'selected'; // Aktivitas diambil
                $lastEndTime = $act['end'];  // Perbarui batas waktu ruang kosong
            } else {
                $act['status'] = 'rejected'; // Aktivitas ditolak karena bentrok
            }
        }

        // Mengembalikan hasil pemrosesan ke Frontend dalam bentuk JSON
        return response()->json([
            'status' => 'success',
            'data' => $activities
        ]);
    }
}