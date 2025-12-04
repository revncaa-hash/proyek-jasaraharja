<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berkas; 
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request) // <-- Pastikan Request ada di sini
    {
        // 1. Ambil Filter dari URL (Request)
        $filter_rs = $request->input('rumah_sakit');
        $filter_bulan = $request->input('bulan');
        $filter_status = $request->input('status');
        $filter_korban = $request->input('nama_korban'); // Mengambil filter Nama Korban

        // 2. Query Dasar (Hanya Filter RS, Bulan, dan Korban)
        $query = Berkas::query();

        if ($filter_rs) {
            $query->where('rumah_sakit', 'like', '%' . $filter_rs . '%');
        }
        if ($filter_bulan) {
            $query->whereMonth('tanggal_masuk', $filter_bulan);
        }
        if ($filter_korban) { // Logika Filter Nama Korban
            $query->where('nama_korban', 'like', '%' . $filter_korban . '%');
        }

        // 3. Hitung Statistik 
        $diterima      = (clone $query)->count();
        
        $selesai    = (clone $query)->whereIn('status', ['Selesai', 'Dibayarkan'])->count();
        
        // PERBAIKAN: Hanya hitung status awal yang eksak
        $belum_lengkap = (clone $query)->where('status', 'Belum Lengkap')->count(); 
        
        $belum_survey  = (clone $query)->where('status', 'Belum Survei')->count(); 
        
        $data_statistik = [
            'diterima'      => $diterima,
            'selesai'       => $selesai,
            'belum_survey'  => $belum_survey,
            'belum_lengkap' => $belum_lengkap
        ];

        // 4. Ambil Data Daftar Korban (Kartu Bawah)
        $query_list = (clone $query);

        if ($filter_status) {
            // PERBAIKAN: Hanya memfilter berdasarkan status yang diklik
            if ($filter_status == 'Belum Survei') {
                $query_list->where('status', 'Belum Survei'); 
            } else if ($filter_status == 'Belum Lengkap') {
                 $query_list->where('status', 'Belum Lengkap'); 
            } else if ($filter_status == 'Selesai') {
                $query_list->whereIn('status', ['Selesai', 'Dibayarkan']);
            } else {
                // Ini untuk status lain, misal status transisional (jika ada)
                $query_list->where('status', $filter_status);
            }
        } else {
            // Jika tidak ada filter status, tampilkan semua yang BELUM SELESAI
            $query_list->whereNotIn('status', ['Selesai', 'Dibayarkan']);
        }
        
        $berkas_belum_selesai_fifo = $query_list->orderBy('tanggal_masuk', 'asc')->get();

        // 5. Ambil Data Riwayat (Selesai)
        $berkas_selesai_riwayat = (clone $query)
            ->whereIn('status', ['Selesai', 'Dibayarkan'])
            ->orderBy('updated_at', 'desc')
            ->select('*', 'tanggal_diselesaikan AS tanggal_selesai') 
            ->limit(10)
            ->get();

        // 6. Data Pendukung Dropdown
        $list_rs = Berkas::select('rumah_sakit')->distinct()->pluck('rumah_sakit');
        $list_bulan = [
            ['value' => 1, 'label' => 'Januari'], ['value' => 2, 'label' => 'Februari'],
            ['value' => 3, 'label' => 'Maret'], ['value' => 4, 'label' => 'April'],
            ['value' => 5, 'label' => 'Mei'], ['value' => 6, 'label' => 'Juni'],
            ['value' => 7, 'label' => 'Juli'], ['value' => 8, 'label' => 'Agustus'],
            ['value' => 9, 'label' => 'September'], ['value' => 10, 'label' => 'Oktober'],
            ['value' => 11, 'label' => 'November'], ['value' => 12, 'label' => 'Desember'],
        ];
        
        // PENTING: Mengirim semua variabel filter ke view
        return view('dashboard.index')->with([
            'data_statistik' => $data_statistik,
            'berkas_belum_selesai_fifo' => $berkas_belum_selesai_fifo,
            'berkas_selesai' => $berkas_selesai_riwayat,
            'list_rs' => $list_rs,
            'list_bulan' => $list_bulan,
            'filter_rs' => $filter_rs,
            'filter_bulan' => $filter_bulan,
            'filter_status' => $filter_status,
            'filter_korban' => $filter_korban, // Kirim variabel ini
        ]);
    }
}