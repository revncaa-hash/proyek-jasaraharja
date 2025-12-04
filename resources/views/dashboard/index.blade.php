<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Analisis Berkas - Jasa Raharja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f9; }
        .card-shadow { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.06); }
        .hover-scale { transition: transform 0.2s; }
        .hover-scale:hover { transform: translateY(-2px); }
        
        /* PERUBAHAN WARNA: pulse-red-urgent untuk status TELAT (Merah) */
        @keyframes pulse-red-urgent {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); } /* Red-500 */
            70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
        .urgent-pulse { animation: pulse-red-urgent 2s infinite; }

        #dropdown-rs::-webkit-scrollbar, #dropdown-bulan::-webkit-scrollbar { width: 5px; }
        #dropdown-rs::-webkit-scrollbar-thumb, #dropdown-bulan::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 4px; }
        #dropdown-rs::-webkit-scrollbar-track, #dropdown-bulan::-webkit-scrollbar-track { background-color: transparent; }

        .custom-focus-blue:focus {
            outline: none !important;
            border-color: #2563eb !important; /* Blue 600 */
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2) !important; /* Ring Blue */
        }
        
        .no-arrow {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        .toast-notification {
            position: fixed;
            top: 20px; 
            left: 50%; 
            transform: translate(-50%, -100%); 
            z-index: 1000; 
            max-width: 900px; 
            width: 80%; 
            transition: transform 0.5s ease-in-out, opacity 0.5s ease-in-out;
            opacity: 0;
        }
        .toast-notification.show {
            transform: translate(-50%, 0); 
            opacity: 1;
        }
    </style>
</head>
<body>
    @php
        $data_statistik = $data_statistik ?? [];
        $diterima      = $data_statistik['diterima'] ?? 0;
        $selesai       = $data_statistik['selesai'] ?? 0;
        $belum_survey  = $data_statistik['belum_survey'] ?? 0;
        $belum_lengkap = $data_statistik['belum_lengkap'] ?? 0;

        $berkas_belum_selesai_fifo = $berkas_belum_selesai_fifo ?? [];
        $berkas_selesai = $berkas_selesai ?? []; 
        $filter_rs = $filter_rs ?? '';
        $filter_bulan = $filter_bulan ?? '';
        $filter_status = $filter_status ?? '';
        $filter_korban = $filter_korban ?? ''; 
        
        $list_rs_db = $list_rs ?? [];
        $list_rs_manual = [
            'RSUD IR. SOEKARNO, KAB. SUKOHARJO',
            'RS DR OEN SOLOBARU, KAB. SUKOHARJO',
            'RS NIRMALA SURI, KAB. SUKOHARJO',
            'RS BEDAH KARIMA UTAMA, KAB. SUKOHARJO',
            'RSUD KAB. KARANGANYAR',
            'RS MUHAMADIYAH, KAB. KARANGANYAR',
            'RS JATI HUSADA, KAB. KARANGANYAR',
            'RSUD DR SOEDIRAN MANGUN S., KAB. WONOGIRI',
            'RS INDOSEHAT, KAB. KARANGANYAR',
            'RS MUHAMMADIYAH SELOGIRI, KAB. WONOGIRI',
            'RS MAGUAN HUSADA, KAB. WONOGIRI',
            'RS MULIA HATI, KAB. WONOGIRI',
            'RS MUHAMMADIYAH SUKOHARJO, KAB. SUKOHARJO',
            'RS UNIVERSITAS SEBELAS MARET, KAB. SUKOHARJO',
            'RS DR SISWANTO LANUD ADI SOEMARMO, KAB. KARANGANYAR',
            'RS AMAL SEHAT, KAB. WONOGIRI',
            'RS ASTRINI, KAB. WONOGIRI',
            'RS ISLAM SURAKARTA YARSIS, KAB. SUKOHARJO',
            'RS ORTHOPEDI DR SOEHARSO, KAB. SUKOHARJO',
            'RS HERMINA WONOGIRI',
            'RS INDRIATI, KAB. SUKOHARJO',
            'RS MUHAMMADIYAH WONOGIRI, KAB. WONOGIRI',
            'RS JAFAR MEDIKA, KAB. KARANGANYAR',
            'RSB FITRI CANDRA, KAB. WONOGIRI',
            'RS PKU MUHAMMADIYAH KARTASURA',
            'RS MANGESTI RAHAYU KARANGANYAR',
        ];
        $all_rs = collect($list_rs_db)->merge($list_rs_manual)->unique()->values()->all();
        
        $list_bulan = $list_bulan ?? [];
        
        $label_terpilih = ''; 
        foreach($list_bulan as $b) {
            if($b['value'] == $filter_bulan) {
                $label_terpilih = $b['label'];
                break;
            }
        }
        $current_bulan_label = $label_terpilih ?: 'Pilih Bulan'; 

        $overdue_count = 0;
        $is_urgent_alert = false;

        foreach ($berkas_belum_selesai_fifo as $berkas) {
            $tanggalMasuk = \Carbon\Carbon::parse($berkas->tanggal_masuk);
            $hariBerjalan = $tanggalMasuk->diffInDays(\Carbon\Carbon::now());
            
            if ($hariBerjalan > 10) {
                $overdue_count++;
                $is_urgent_alert = true;
            }
        }
    @endphp

    <div class="min-h-screen bg-gray-50 pb-12">
        
        {{-- HEADER --}}
        <header class="bg-blue-700 shadow-lg sticky top-0 z-50">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <h1 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-chart-line"></i> Dashboard Analisis Berkas
                </h1>
                <div class="flex items-center gap-3">
                    <a href="{{ route('berkas.create') }}" class="bg-white hover:bg-blue-50 text-blue-700 text-sm font-semibold py-1.5 px-3 rounded-lg shadow transition duration-150 flex items-center gap-2 cursor-pointer">
                        <i class="fas fa-plus"></i> Berkas
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold py-1.5 px-3 rounded-lg shadow transition duration-150 flex items-center gap-2 cursor-pointer">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- NOTIFIKASI --}}
        @if ($is_urgent_alert)
            <div id="toast-urgent" class="toast-notification bg-red-100 border-l-4 border-red-600 text-red-700 p-4 rounded shadow-lg transition duration-500">
                <p class="font-bold">⚠️ PERINGATAN KRITIS!</p>
                <p>Terdapat {{ $overdue_count }} berkas yang sudah lebih dari 10 hari dan memerlukan penanganan segera!</p>
            </div>
        @endif
        
        @if (session('success'))
            <div id="toast-success" class="toast-notification bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-lg transition duration-500">
                <p class="font-bold">Berhasil!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 space-y-8">
            
            {{-- FILTER BOX --}}
            <div class="bg-white p-4 rounded-xl card-shadow relative z-40">
                <form method="GET" action="{{ route('dashboard') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end" id="filter-form">
                    
                    <input type="hidden" name="nama_korban" id="hidden-nama-korban" value="{{ $filter_korban }}">
                    
                    {{-- 1. INPUT CARI RUMAH SAKIT --}}
                    <div class="md:col-span-5 relative">
                        <div class="relative group">
                            <input type="text" id="input-rs" name="rumah_sakit" value="{{ $filter_rs }}" 
                                   class="pl-9 w-full h-9 rounded-lg border-gray-300 shadow-sm p-2 border custom-focus-blue transition cursor-text bg-white text-xs" 
                                   autocomplete="off" placeholder="Cari Rumah Sakit">
                            <i class="far fa-hospital absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 z-10 pointer-events-none text-xs"></i>
                            <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                            <ul id="dropdown-rs" class="hidden absolute z-50 left-0 w-full bg-white border border-gray-200 rounded-lg shadow-xl mt-1 max-h-60 overflow-y-auto custom-scrollbar"></ul>
                        </div>
                    </div>
                    
                    {{-- 2. INPUT PILIH BULAN --}}
                    <div class="md:col-span-6 relative">
                        <input type="hidden" name="bulan" id="value-bulan" value="{{ $filter_bulan }}">
                        
                        <div id="trigger-bulan" class="w-full h-9 rounded-lg border border-gray-300 shadow-sm pl-9 pr-3 flex items-center cursor-pointer bg-white focus-within:border-blue-600 focus-within:ring-2 focus-within:ring-blue-600 transition relative">
                            <i class="far fa-calendar-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                            <span id="label-bulan" class="text-gray-700 text-xs truncate">{{ $current_bulan_label }}</span>
                            <i id="arrow-bulan" class="fas fa-chevron-down text-gray-400 pointer-events-none text-xs absolute right-3 top-1/2 transform -translate-y-1/2"></i>
                        </div>
                        <ul id="dropdown-bulan" class="hidden absolute z-50 left-0 w-full bg-white border border-gray-200 rounded-lg shadow-xl mt-1 max-h-60 overflow-y-auto custom-scrollbar">
                            @foreach ($list_bulan as $bulan)
                                <li data-value="{{ $bulan['value'] }}" 
                                    data-label="{{ $bulan['label'] }}"
                                    onclick="selectBulan(this.dataset.value, this.dataset.label)" 
                                    class="px-4 py-2 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-700 cursor-pointer border-b border-gray-100 last:border-none transition flex items-center justify-between group">
                                    <span>{{ $bulan['label'] }}</span>
                                    @if($filter_bulan == $bulan['value'])
                                        <i class="fas fa-check text-blue-600 text-xs"></i>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    
                    {{-- 4. TOMBOL FILTER DAN RESET --}}
                    <div class="flex space-x-2">
                        <button type="submit" class="w-9 h-9 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow transition duration-150 flex items-center justify-center text-xs" title="Tampilkan Data">
                            <i class="fas fa-search"></i> 
                        </button>
                        <a href="{{ route('dashboard') }}" class="w-9 h-9 bg-gray-100 hover:bg-gray-200 text-gray-600 font-medium rounded-lg transition duration-150 flex items-center justify-center shadow-sm text-xs" title="Reset Filter">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 relative z-0">
                <div class="bg-white p-6 rounded-xl card-shadow lg:col-span-2 flex flex-col">
                    <h3 class="text-lg font-semibold text-gray-800 mb-6">Analisis Penyelesaian</h3>
                    <div class="flex-grow flex items-center justify-center relative" style="min-height: 300px;">
                        @if ($diterima > 0)
                            <canvas id="pieChart"></canvas>
                        @else
                            <div class="text-center text-gray-400">
                                <i class="fas fa-chart-pie text-6xl mb-3 opacity-20"></i>
                                <p>Mohon maaf, data tidak ditemukan.</p>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="lg:col-span-1 border-l pl-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Ringkasan Filter</h3>
                    <div class="space-y-3">
                        <div onclick="filterByStatus('')" class="cursor-pointer bg-blue-50 p-3 rounded-lg border-l-4 border-blue-500 hover-scale transition transform hover:-translate-y-1 shadow-sm hover:shadow-md">
                            <p class="text-xs font-bold text-gray-500 uppercase">Berkas Diterima</p>
                            <div class="flex justify-between items-end">
                                <p class="text-2xl font-extrabold text-gray-800">{{ $diterima }}</p>
                                <i class="fas fa-folder-open text-blue-200 text-2xl"></i>
                            </div>
                        </div>
                        <div onclick="showDibayarkanDetailModal()" class="cursor-pointer bg-green-100 p-3 rounded-lg border-l-4 border-green-600 hover-scale transition transform hover:-translate-y-1 shadow-sm hover:shadow-md">
                            <p class="text-xs font-bold text-green-700 uppercase">Berkas Dibayarkan</p>
                            <div class="flex justify-between items-end">
                                <p class="text-2xl font-extrabold text-green-900">{{ $selesai }}</p>
                                <i class="fas fa-check-circle text-green-400 text-2xl"></i>
                            </div>
                        </div>
                        <div onclick="filterByStatus('Belum Survei')" class="cursor-pointer bg-yellow-50 p-3 rounded-lg border-l-4 border-yellow-500 hover-scale transition transform hover:-translate-y-1 shadow-sm hover:shadow-md">
                            <p class="text-xs font-bold text-gray-500 uppercase">Berkas Belum Survei</p>
                            <div class="flex justify-between items-end">
                                <p class="text-2xl font-extrabold text-gray-800">{{ $belum_survey }}</p>
                            <i class="fas fa-search text-yellow-200 text-2xl"></i>
                            </div>
                        </div>
                        <div onclick="filterByStatus('Belum Lengkap')" class="cursor-pointer bg-red-50 p-3 rounded-lg border-l-4 border-red-500 hover-scale transition transform hover:-translate-y-1 shadow-sm hover:shadow-md">
                            <p class="text-xs font-bold text-gray-500 uppercase">Berkas Belum Lengkap</p>
                            <div class="flex justify-between items-end">
                                <p class="text-2xl font-extrabold text-gray-800">{{ $belum_lengkap }}</p>
                                <i class="fas fa-exclamation-triangle text-red-200 text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-0">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2 mb-2 md:mb-0 md:me-4"> <i class="fas fa-users text-blue-600"></i> 
                        @if($filter_status)
                            Daftar Korban {{ $filter_status }}</span>
                        @else
                            Daftar Korban Belum Selesai (All)
                        @endif
                    </h2>
                    
                    <div class="w-full md:w-96">
                        <div class="relative group">
                            <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 z-10 pointer-events-none text-xs"></i>
                            <input type="text" id="input-search-korban" value="{{ $filter_korban }}" 
                                onchange="updateKorbanFilter(this.value)"
                                class="pl-9 pr-3 w-full h-9 rounded-lg border-gray-300 shadow-sm p-2 border focus:ring-2 focus:ring-blue-200 focus:border-blue-500 transition cursor-text bg-white text-xs" 
                                autocomplete="off" placeholder="Cari Nama Korban">
                        </div>
                    </div>
                </div>
                
                @if (collect($berkas_belum_selesai_fifo)->isEmpty())
                    <div class="bg-white rounded-xl p-12 text-center card-shadow">
                        <i class="fas fa-clipboard-check text-green-500 text-5xl mb-4"></i>
                        <p class="text-gray-500 text-lg">Mohon maaf, data tidak ditemukan.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach ($berkas_belum_selesai_fifo as $index => $berkas)
                            @php
                                $tanggalMasuk = \Carbon\Carbon::parse($berkas->tanggal_masuk);
                                $hariBerjalan = $tanggalMasuk->diffInDays(now());
                                
                                $statusColor = 'cyan'; $statusText = 'AMAN'; $statusMessage = "Baru {$hariBerjalan} Hari";
                                $borderClass = 'border-cyan-500 border-l-4'; $bgHeader = 'bg-cyan-50';
                                $isUrgentPulse = false;
                                
                                $isFinished = ($berkas->status == 'Selesai' || $berkas->status == 'Dibayarkan'); 

                                if ($isFinished) {
                                    $statusColor = 'green'; $statusText = 'SELESAI'; 
                                    $statusMessage = "Tgl Selesai: " . \Carbon\Carbon::parse($berkas->tanggal_selesai)->isoFormat('D MMM Y');
                                    $borderClass = 'border-green-500 border-l-4'; $bgHeader = 'bg-green-50';
                                    $isUrgentPulse = false;
                                } elseif ($hariBerjalan > 10) {
                                    $telatHari = $hariBerjalan - 10;
                                    $statusColor = 'red'; $statusText = 'TELAT';
                                    $statusMessage = "Telat {$telatHari} Hari";
                                    $borderClass = 'border-red-500 border-l-4'; $bgHeader = 'bg-red-50';
                                    $isUrgentPulse = true;
                                } elseif ($hariBerjalan >= 7) {
                                    $statusColor = 'yellow'; $statusText = 'WASPADA';
                                    $statusMessage = "Sudah {$hariBerjalan} Hari";
                                    $borderClass = 'border-yellow-500 border-l-4'; $bgHeader = 'bg-yellow-50';
                                    $isUrgentPulse = false;
                                }
                            @endphp

                            <div class="bg-white rounded-xl card-shadow overflow-hidden flex flex-col hover-scale {{ $borderClass }}">
                                {{-- HEADER KARTU --}}
                                <div class="{{ $bgHeader }} px-5 py-3 border-b border-gray-100 flex justify-between items-center">
                                    <div class="flex items-center gap-2">
                                        <span class="bg-white text-gray-600 text-xs font-bold px-2 py-1 rounded border shadow-sm flex items-center gap-1">
                                            <i class="far fa-calendar-alt text-gray-400"></i> {{ $tanggalMasuk->isoFormat('D MMM Y') }}
                                        </span>
                                    </div>
                                    <span class="text-xs font-bold px-2 py-1 rounded text-white bg-{{ $statusColor }}-500 {{ $isUrgentPulse ? 'urgent-pulse' : '' }} flex items-center gap-1 shadow-sm">
                                        <i class="far fa-clock"></i> {{ $statusMessage }}
                                    </span>
                                </div>
                                
                                <div class="p-5 flex-grow">
                                    <div class="mb-4">
                                        <h3 class="text-lg font-bold text-gray-800 leading-tight mb-3">{{ $berkas->nama_korban }}</h3>
                                        
                                        {{-- INFORMASI TAMBAHAN DIKEMBALIKAN (RS, ASAL, NO LP) --}}
                                        <div class="flex items-center text-xs text-gray-600 gap-2 mb-1">
                                            <i class="far fa-hospital text-blue-400"></i>
                                            <span class="truncate font-medium">{{ $berkas->rumah_sakit }}</span>
                                        </div>
                                        <div class="flex items-center text-xs text-gray-600 gap-2 mb-2">
                                            <i class="fas fa-building text-blue-400"></i>
                                            <span class="truncate">{{ $berkas->asal_berkas }}</span>
                                        </div>
                                        <div class="text-xs text-gray-500 bg-gray-50 p-2 rounded border border-gray-100 mt-2">
                                            <span class="font-semibold block mb-1 text-gray-400">No. Laporan Polisi:</span>
                                            <span class="font-mono text-gray-700 break-all">{{ $berkas->no_lp ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="bg-gray-50 px-5 py-3 border-t border-gray-100 flex justify-end">
                                    @if (!$isFinished)
                                    <div class="flex items-center gap-2">
                                        <button 
                                            onclick="openUpdateModal(this)"
                                            data-id="{{ $berkas->id }}"
                                            data-nama="{{ $berkas->nama_korban }}"
                                            data-nolp="{{ $berkas->no_lp ?? '' }}"
                                            data-tgl="{{ $berkas->tanggal_masuk }}"
                                            data-asal="{{ $berkas->asal_berkas ?? '' }}"
                                            data-rs="{{ $berkas->rumah_sakit }}"
                                            class="bg-{{ $statusColor }}-600 hover:bg-{{ $statusColor }}-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm transition flex items-center gap-2">
                                            <i class="fas fa-edit"></i> Proses
                                        </button>
                                        <form method="POST" action="{{ route('berkas.destroy', $berkas->id) }}" onsubmit="return confirm('Anda yakin ingin menghapus berkas ini secara permanen?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm transition flex items-center gap-2">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                    @else
                                    <span class="text-sm text-green-700 font-semibold py-1 px-3">
                                        <i class="fas fa-check-circle"></i> Selesai
                                    </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div id="modal-update" class="fixed inset-0 bg-gray-900 bg-opacity-60 hidden items-center justify-center z-50 backdrop-blur-sm transition-opacity">
                <div class="bg-white rounded-xl w-full max-w-lg shadow-2xl transform scale-95 transition-transform duration-200" id="modal-update-panel">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-blue-50 rounded-t-xl">
                        <h3 class="text-lg font-normal text-gray-800 flex items-center gap-2">
                            <i class="fas fa-file-signature text-blue-600"></i> Update Berkas
                        </h3>
                        <button onclick="closeUpdateModal()" class="text-gray-400 hover:text-blue-500 text-2xl">&times;</button>
                    </div>

                    <form id="form-update-berkas" method="POST" action="">
                        @csrf
                        @method('PUT')
                        <div class="p-6 space-y-4">
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Korban</label>
                                    <input type="text" id="modal_nama_korban" class="w-full bg-gray-100 border-gray-200 rounded-lg px-3 py-2 text-gray-700 cursor-not-allowed text-xs outline-none font-normal" readonly>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Masuk</label>
                                    <input type="text" id="modal_tanggal_masuk" class="w-full bg-gray-100 border-gray-200 rounded-lg px-3 py-2 text-gray-700 cursor-not-allowed text-xs outline-none font-normal" readonly>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Rumah Sakit</label>
                                    <input type="text" id="modal_rumah_sakit" class="w-full bg-gray-100 border-gray-200 rounded-lg px-3 py-2 text-gray-700 cursor-not-allowed text-xs outline-none font-normal" readonly>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Asal Berkas</label>
                                    <input type="text" id="modal_asal_berkas" class="w-full bg-gray-100 border-gray-200 rounded-lg px-3 py-2 text-gray-700 cursor-not-allowed text-xs outline-none font-normal" readonly>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">No. Laporan Polisi (LP)</label>
                                <input type="text" name="no_lp" id="modal_no_lp" class="w-full bg-gray-100 border-gray-200 rounded-lg px-3 py-2 text-gray-700 cursor-not-allowed text-xs outline-none font-normal" readonly>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Update Status Berkas</label>
                                <div class="relative group">
                                    <input type="text" id="modal_status_display" placeholder="" readonly
                                           class="w-full rounded-lg border-gray-300 border p-2.5 px-3 focus:ring-2 focus:ring-blue-200 focus:border-blue-500 transition outline-none shadow-sm cursor-pointer bg-white h-[42px] text-xs font-normal">
                                    
                                    <input type="hidden" name="status" id="modal_status_real" required>
                                    <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>

                                    <ul id="modal_status_dropdown" class="hidden absolute z-50 w-full bg-white border border-gray-200 rounded-lg shadow-xl mt-1 overflow-hidden">
                                        <li class="px-4 py-2 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-700 cursor-pointer transition border-b border-gray-100" onclick="pilihStatusUpdate('Selesai')">Selesai</li>
                                    </ul>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Diselesaikan</label>
                                <input type="text" name="tanggal_selesai" id="modal_tanggal_selesai_flatpickr" 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 custom-focus-blue transition-colors duration-200 text-xs font-normal">
                            </div>

                        </div>

                        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-xl flex justify-end gap-3">
                            <button type="button" onclick="closeUpdateModal()" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-md transition flex items-center gap-2">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div id="modal-dibayarkan-detail" class="fixed inset-0 bg-gray-900 bg-opacity-60 hidden items-center justify-center z-50 backdrop-blur-sm transition-opacity">
                <div class="bg-white rounded-xl w-full max-w-3xl shadow-2xl transform scale-95 transition-transform duration-200" id="modal-dibayarkan-panel">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-green-50 rounded-t-xl">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-check-circle text-green-600"></i> Detail Berkas Dibayarkan
                        </h3>
                        <button onclick="closeDibayarkanDetailModal()" class="text-gray-400 hover:text-green-500 text-2xl">&times;</button>
                    </div>

                    <div id="dibayarkan-content" class="p-6 max-h-[70vh] overflow-y-auto">
                        </div>

                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-xl flex justify-end">
                        <button type="button" onclick="closeDibayarkanDetailModal()" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Tutup</button>
                    </div>
                </div>
            </div>

            <div id="app-data" 
                 data-all-rs="{{ json_encode($all_rs) }}"
                 data-statistik="{{ json_encode($data_statistik) }}" 
                 data-berkas-selesai="{{ json_encode($berkas_selesai) }}"
                 class="hidden">
            </div>
        </main>
    </div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
<script>
    const appDataElement = document.getElementById('app-data');
    const allRS = JSON.parse(appDataElement.getAttribute('data-all-rs'));
    const dataStatistik = JSON.parse(appDataElement.getAttribute('data-statistik'));
    const dataBerkasSelesai = JSON.parse(appDataElement.getAttribute('data-berkas-selesai')); 
    
    const inputRs = document.getElementById('input-rs');
    const dropdownRs = document.getElementById('dropdown-rs');

    function renderDropdown(items) {
        dropdownRs.innerHTML = '';
        if (items.length === 0) {
            dropdownRs.innerHTML = '<li class="px-4 py-2 text-xs text-gray-500 italic bg-white">Tidak ditemukan</li>';
        } else {
            items.forEach(rs => {
                const li = document.createElement('li');
                li.className = 'px-4 py-2 text-xs text-gray-700 hover:bg-blue-50 hover:text-blue-700 cursor-pointer transition border-b border-gray-100 last:border-none bg-white';
                li.textContent = rs;
                li.onclick = () => {
                    inputRs.value = rs;
                    dropdownRs.classList.add('hidden');
                    document.getElementById('filter-form').submit();
                };
                dropdownRs.appendChild(li);
            });
        }
    }

    inputRs.addEventListener('focus', () => {
        if (inputRs.value === "") { 
            renderDropdown(allRS);
        } else {
            const keyword = inputRs.value.toLowerCase();
            const filtered = allRS.filter(rs => rs.toLowerCase().includes(keyword));
            renderDropdown(filtered);
        }
        dropdownRs.classList.remove('hidden');
        closeBulanDropdown(); 
    });

    inputRs.addEventListener('input', (e) => {
        const keyword = e.target.value.toLowerCase();
        const filtered = allRS.filter(rs => rs.toLowerCase().includes(keyword));
        renderDropdown(filtered);
        dropdownRs.classList.remove('hidden');
    });

    if (dataStatistik.diterima > 0) {
        const ctx = document.getElementById('pieChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut', 
            data: {
                labels: ['Dibayarkan', 'Belum Survei', 'Belum Lengkap'],
                datasets: [{
                    data: [dataStatistik.selesai, dataStatistik.belum_survey, dataStatistik.belum_lengkap],
                    backgroundColor: ['rgba(34, 197, 94, 0.8)', 'rgba(234, 179, 8, 0.8)', 'rgba(239, 68, 68, 0.8)'],
                    borderColor: ['#ffffff', '#ffffff', '#ffffff'],
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%', 
                plugins: { 
                    legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } },
                    tooltip: {
                        displayColors: false, 
                        callbacks: {
                            label: function(context) {
                                let value = context.raw;
                                let total = context.chart._metasets[context.datasetIndex].total;
                                let percentage = Math.round((value / total) * 100) + '%';
                                return context.label + ': ' + percentage;
                            }
                        }
                    }
                },
                onClick: null 
            }
        });
    }

    const triggerBulan = document.getElementById('trigger-bulan');
    const dropdownBulan = document.getElementById('dropdown-bulan');
    const arrowBulan = document.getElementById('arrow-bulan');
    const valueBulan = document.getElementById('value-bulan');
    const labelBulan = document.getElementById('label-bulan');

    triggerBulan.addEventListener('click', (e) => {
        e.stopPropagation();
        const isHidden = dropdownBulan.classList.contains('hidden');
        document.getElementById('dropdown-rs').classList.add('hidden');

        if (isHidden) {
            dropdownBulan.classList.remove('hidden');
            triggerBulan.classList.add('ring-2', 'ring-blue-600', 'border-blue-600'); 
            arrowBulan.style.transform = 'translateY(-50%) rotate(180deg)';
        } else {
            closeBulanDropdown();
        }
    });

    window.selectBulan = function(val, label) {
        valueBulan.value = val; 
        labelBulan.textContent = label || 'Pilih Bulan...'; 
        closeBulanDropdown();
        document.getElementById('filter-form').submit();
    }

    function closeBulanDropdown() {
        dropdownBulan.classList.add('hidden');
        triggerBulan.classList.remove('ring-2', 'ring-blue-600', 'border-blue-600');
        arrowBulan.style.transform = 'translateY(-50%) rotate(0deg)'; 
    }

    const modalUpdate = document.getElementById('modal-update');
    const modalUpdatePanel = document.getElementById('modal-update-panel');
    const formUpdate = document.getElementById('form-update-berkas');
    
    const statusDisplay = document.getElementById('modal_status_display');
    const statusReal = document.getElementById('modal_status_real');
    const statusDropdown = document.getElementById('modal_status_dropdown');
    
    const tanggalSelesaiInput = document.getElementById('modal_tanggal_selesai_flatpickr');

    statusDisplay.addEventListener('click', (e) => {
        e.stopPropagation();
        statusDropdown.classList.toggle('hidden');
    });

    window.pilihStatusUpdate = function(value) {
        statusDisplay.value = value;
        statusReal.value = value;
        statusDropdown.classList.add('hidden');
    };
    
    formUpdate.addEventListener('submit', function(e) {
        const tanggalSelesaiValue = document.querySelector('input[name="tanggal_selesai"]').value; 

        if (tanggalSelesaiValue) {
            statusReal.value = 'Selesai'; 
        } else if (statusReal.value === 'Selesai') {
             if (!confirm('Anda memilih status "Selesai" tetapi Tanggal Diselesaikan kosong. Apakah Anda yakin?')) {
                e.preventDefault();
            }
        }
    });

    function openUpdateModal(btn) {
        const id = btn.getAttribute('data-id');
        const nama = btn.getAttribute('data-nama');
        const noLp = btn.getAttribute('data-nolp');
        const tglMasuk = btn.getAttribute('data-tgl');
        const asalBerkas = btn.getAttribute('data-asal'); 
        // Mengambil data-rs baru
        const rs = btn.getAttribute('data-rs'); 

        statusDisplay.value = "";
        statusReal.value = "";
        statusDropdown.classList.add('hidden'); 

        let formattedDateDisplay = tglMasuk;
        if (tglMasuk) {
            try {
                const dateObj = new Date(tglMasuk.replace(/-/g, '/')); 
                const options = { day: 'numeric', month: 'long', year: 'numeric' };
                formattedDateDisplay = dateObj.toLocaleDateString('id-ID', options); 
            } catch (e) {
                formattedDateDisplay = tglMasuk; 
            }
        }

        formUpdate.action = "{{ route('berkas.update_status', ['id' => ':id']) }}".replace(':id', id);

        document.getElementById('modal_nama_korban').value = nama;
        document.getElementById('modal_no_lp').value = noLp;
        document.getElementById('modal_tanggal_masuk').value = formattedDateDisplay;
        document.getElementById('modal_asal_berkas').value = asalBerkas; 
        
        // Update field Rumah Sakit di Modal
        document.getElementById('modal_rumah_sakit').value = rs;
        
        const fp = document.getElementById('modal_tanggal_selesai_flatpickr')._flatpickr;
        
        if (fp) {
            fp.clear(); 
        }

        modalUpdate.classList.remove('hidden');
        modalUpdate.classList.add('flex');
        setTimeout(() => {
            modalUpdatePanel.classList.remove('scale-95');
            modalUpdatePanel.classList.add('scale-100');
        }, 10);
    }

    function closeUpdateModal() {
        modalUpdatePanel.classList.remove('scale-100');
        modalUpdatePanel.classList.add('scale-95');
        statusDropdown.classList.add('hidden'); 
        setTimeout(() => {
            modalUpdate.classList.add('hidden');
            modalUpdate.classList.remove('flex');
        }, 150);
    }
    
    const modalDibayarkanDetail = document.getElementById('modal-dibayarkan-detail');
    const modalDibayarkanPanel = document.getElementById('modal-dibayarkan-panel');
    const dibayarkanContent = document.getElementById('dibayarkan-content');
    
    function showDibayarkanDetailModal() {
        let cardsHtml = '';
        
        if (dataBerkasSelesai.length === 0) {
            cardsHtml = `
                <div class="bg-gray-50 rounded-xl p-12 text-center border border-gray-200">
                    <i class="fas fa-search text-gray-400 text-5xl mb-4"></i>
                    <p class="text-gray-500 text-lg">Mohon maaf, belum ada berkas yang tercatat sebagai Selesai.</p>
                </div>
            `;
            modalDibayarkanPanel.classList.remove('max-w-3xl'); 
            modalDibayarkanPanel.classList.add('max-w-lg'); 
        } else {
            modalDibayarkanPanel.classList.remove('max-w-lg'); 
            modalDibayarkanPanel.classList.add('max-w-3xl'); 
            
            cardsHtml = '<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">';
            
            dataBerkasSelesai.forEach((berkas, index) => {
                const formatDate = (dateString) => {
                    if (!dateString) return '-';
                    const options = {day: 'numeric', month: 'short', year: 'numeric'};
                    let date = new Date(dateString.replace(/-/g, '/')); 
                    if (isNaN(date.getTime())) {
                        return dateString; 
                    }
                    return date.toLocaleDateString('id-ID', options);
                }

                const tglMasuk = formatDate(berkas.tanggal_masuk);
                const tglSelesai = formatDate(berkas.tanggal_selesai);
                
                cardsHtml += `
                    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-green-300">
                        <div class="bg-green-50 px-4 py-2 border-b border-green-100 flex justify-between items-center">
                            <span class="bg-white text-gray-600 text-xs font-bold px-2 py-1 rounded border shadow-sm">#${index + 1}</span>
                            <span class="text-xs font-bold text-green-700 flex items-center gap-1">
                                <i class="fas fa-check-circle"></i> Selesai
                            </span>
                        </div>
                        <div class="p-4">
                            <div class="text-xs text-gray-500 mb-1 flex items-center gap-1">
                                <i class="far fa-calendar-alt"></i> Masuk: ${tglMasuk}
                            </div>
                            <h3 class="text-lg font-bold text-gray-800 leading-tight mb-3">${berkas.nama_korban}</h3>
                            <div class="flex items-center text-sm text-gray-600 gap-2 mb-3">
                                <i class="far fa-hospital text-blue-400"></i>
                                <span class="truncate font-medium">${berkas.rumah_sakit}</span>
                            </div>
                            
                            <div class="space-y-2 text-xs bg-gray-50 p-2 rounded border border-gray-100">
                                <div>
                                    <span class="font-semibold block text-gray-400">No. Laporan Polisi:</span>
                                    <span class="font-mono text-gray-700 break-all">${berkas.no_lp || '-'}</span>
                                </div>
                                <div>
                                    <span class="font-semibold block text-green-600">Tanggal Selesai:</span>
                                    <span class="font-bold text-green-700">${tglSelesai}</span>
                                </div>
                            </div>
                        </div>
                        <div class="h-2 bg-green-100 rounded-b-xl"></div>
                    </div>
                `;
            });
            cardsHtml += '</div>';
        }

        dibayarkanContent.innerHTML = cardsHtml;

        modalDibayarkanDetail.classList.remove('hidden');
        modalDibayarkanDetail.classList.add('flex');
        setTimeout(() => {
            modalDibayarkanPanel.classList.remove('scale-95');
            modalDibayarkanPanel.classList.add('scale-100');
        }, 10);
    }

    function closeDibayarkanDetailModal() {
        modalDibayarkanPanel.classList.remove('scale-100');
        modalDibayarkanPanel.classList.add('scale-95');
        setTimeout(() => {
            modalDibayarkanDetail.classList.add('hidden');
            modalDibayarkanDetail.classList.remove('flex');
        }, 150);
    }

    function filterByStatus(status) {
        const url = new URL(window.location.href);
        if (status) {
            url.searchParams.set('status', status);
        } else {
            url.searchParams.delete('status'); 
        }
        window.location.href = url.toString();
    }

    function updateKorbanFilter(value) {
        document.getElementById('hidden-nama-korban').value = value;
        
        const url = new URL(window.location.href);
        const filterKorban = document.getElementById('hidden-nama-korban').value;
        const filterRs = document.getElementById('input-rs').value;
        const filterBulan = document.getElementById('value-bulan').value;
        
        url.searchParams.set('nama_korban', filterKorban);
        url.searchParams.set('rumah_sakit', filterRs);
        url.searchParams.set('bulan', filterBulan);
        
        const currentStatus = url.searchParams.get('status');
        if (currentStatus) {
            url.searchParams.set('status', currentStatus);
        } else {
            url.searchParams.delete('status');
        }
        
        window.location.href = url.toString();
    }

    document.addEventListener('click', (e) => {
        if (!triggerBulan.contains(e.target) && !dropdownBulan.contains(e.target)) {
            closeBulanDropdown();
        }
        if (!inputRs.contains(e.target) && !dropdownRs.contains(e.target)) {
            dropdownRs.classList.add('hidden');
        }
        if (!statusDisplay.contains(e.target) && !statusDropdown.contains(e.target)) {
            statusDropdown.classList.add('hidden');
        }
        if (e.target === modalUpdate) {
            closeUpdateModal();
        }
        if (e.target === modalDibayarkanDetail) {
            closeDibayarkanDetailModal();
        }
    });
    
    const toastSuccess = document.getElementById('toast-success');
    const toastUrgent = document.getElementById('toast-urgent');

    function initializeToast(toastElement) {
        if (toastElement) {
            setTimeout(() => {
                toastElement.classList.add('show');
            }, 50);

            setTimeout(() => {
                toastElement.classList.remove('show');
                setTimeout(() => toastElement.remove(), 500);
            }, 8000);
        }
    }
    
    initializeToast(toastSuccess);
    initializeToast(toastUrgent);
    
    flatpickr("#modal_tanggal_selesai_flatpickr", {
        locale: "id",
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d-m-Y", 
        allowInput: true
    });
</script>
</body>
</html>