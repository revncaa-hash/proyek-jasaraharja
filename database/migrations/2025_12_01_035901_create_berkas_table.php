<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('berkas', function (Blueprint $table) {
            $table->id(); // Kunci utama
            
            // --- DATA BERKAS ---
            $table->string('no_lp')->nullable(); // Nomor Laporan Polisi
            $table->string('nama_korban');
            $table->string('rumah_sakit');
            
            // [BARU] Kolom Kelengkapan Berkas
            // Diletakkan di sini agar rapi
            $table->string('kelengkapan_berkas')->nullable(); 

            $table->date('tanggal_masuk');
            
            // --- TRACKING STATUS ---
            // Tanggal diselesaikan (nullable karena awal masuk belum selesai)
            $table->date('tanggal_diselesaikan')->nullable(); 
            
            // Status (Menggunakan format lama Anda 'enum' agar logika tidak rusak)
            // Catatan: Pastikan di Controller nanti statusnya sesuai pilihan ini ('Masuk', 'Diproses', 'Selesai')
            // Atau jika Anda mengubahnya menjadi 'selesai' (huruf kecil) di controller, sesuaikan di sini.
            // Agar aman dengan kode Controller sebelumnya, saya ubah defaultnya jadi string biasa atau sesuaikan enumnya.
            // Di sini saya pakai string biasa agar lebih fleksibel menerima 'selesai', 'baru', dll.
            $table->string('status')->default('baru'); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berkas');
    }
};