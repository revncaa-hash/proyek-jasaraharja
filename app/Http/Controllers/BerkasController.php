<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BerkasController extends Controller
{
    /**
     * Menampilkan halaman input berkas baru.
     */
    public function create()
    {
        // Mengambil daftar Rumah Sakit dari database agar bisa dipilih/dicari
        $list_rs = Berkas::select('rumah_sakit')->distinct()->pluck('rumah_sakit');

        // Menggunakan with() dan array eksplisit untuk menghindari error compact()
        return view('berkas.create')->with(['list_rs' => $list_rs]);
    }

    /**
     * Menyimpan data berkas ke database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_korban' => 'required|string|max:255',
            'asal_berkas' => 'required|string|max:255', // TAMBAHAN: Validasi field baru
            'rumah_sakit' => 'required|string|max:255',
            'no_lp' => 'nullable|string|max:255',
            'kelengkapan_berkas' => 'required|string',
            'tanggal_masuk' => 'required|date',
        ]);

        // Simpan ke database
        $berkas = new Berkas();
        $berkas->nama_korban = $request->nama_korban;
        $berkas->asal_berkas = $request->asal_berkas; // TAMBAHAN: Menyimpan field baru
        $berkas->rumah_sakit = $request->rumah_sakit;
        $berkas->no_lp = $request->no_lp;
        $berkas->kelengkapan_berkas = $request->kelengkapan_berkas;
        $berkas->tanggal_masuk = $request->tanggal_masuk;
        
        // Isi otomatis kolom tahun_bulan
        $berkas->tahun_bulan = Carbon::parse($request->tanggal_masuk)->format('Y-m');
        
        // Status awal diambil dari input kelengkapan_berkas ('Belum Lengkap' atau 'Belum Survey')
        $berkas->status = $request->kelengkapan_berkas; 

        $berkas->save();

        return redirect()->route('dashboard')->with('success', 'Berkas baru berhasil dicatat.');
    }

    /**
     * Update status berkas (Logika Jenjang Status Baru).
     * Menangani update No LP, Status, dan Tanggal.
     */
    public function updateStatus(Request $request, $id)
    {
        $berkas = Berkas::findOrFail($id);
        
        $new_status = $request->input('status');

        // 1. Simpan No LP jika user mengisinya di modal
        if($request->has('no_lp')) {
            $berkas->no_lp = $request->no_lp;
        }
        
        // 2. Logika Jenjang Status Akhir (Selesai, menggantikan Dibayarkan)
        // Jika ada tanggal selesai diisi, BERKAS HARUS JADI SELESAI (Mengoverride pilihan dropdown)
        if ($request->filled('tanggal_selesai')) {
            $berkas->status = 'Selesai'; // Status akhir hanya 'Selesai'
            
            // Menggunakan kolom database yang benar: tanggal_diselesaikan
            $berkas->tanggal_diselesaikan = $request->input('tanggal_selesai', now()); 
            
        } 
        
        // Kasus 2: Update status transisional (Sudah Lengkap atau Sudah Survey)
        else {
            // Mengambil status dari modal yang dibatasi ('Sudah Lengkap' atau 'Sudah Survey' atau 'Selesai')
            $berkas->status = $new_status;
            
            // Kosongkan tanggal diselesaikan jika status bukan Selesai
            $berkas->tanggal_diselesaikan = null;
        }

        $berkas->save();

        return redirect()->back()->with('success', 'Data berkas berhasil diperbarui.');
    }
    
    /**
     * Menghapus data berkas dari database.
     * Metode ini dipanggil oleh tombol Hapus Berkas di modal Update.
     */
    public function destroy($id)
    {
        // Temukan berkas atau tampilkan error 404 jika tidak ditemukan
        $berkas = Berkas::findOrFail($id);
        $berkas->delete();

        return redirect()->route('dashboard')->with('success', 'Berkas berhasil dihapus secara permanen.');
    }
}