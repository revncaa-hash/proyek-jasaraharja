<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Analisis Berkas - Jasa Raharja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f9; }
        .card-shadow { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.06); }
        .hover-scale { transition: transform 0.2s; }
        .hover-scale:hover { transform: translateY(-2px); }
        
        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
        .urgent-pulse { animation: pulse-red 2s infinite; }

        /* Scrollbar untuk dropdown agar rapi */
        #dropdown-rs::-webkit-scrollbar { width: 5px; }
        #dropdown-rs::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 4px; }
        #dropdown-rs::-webkit-scrollbar-track { background-color: transparent; }
    </style>
</head>
<body>
    @php
        $data_statistik = $data_statistik ?? ['total_berkas'=>0, 'selesai'=>0, 'belum_selesai'=>0];
        $berkas_belum_selesai_fifo = $berkas_belum_selesai_fifo ?? [];
        $berkas_selesai = $berkas_selesai ?? []; 
        $filter_rs = $filter_rs ?? '';
        $filter_bulan = $filter_bulan ?? '';
        
        $list_rs_db = $list_rs ?? [];
        // DAFTAR RUMAH SAKIT BARU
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
        // KUNCI PERBAIKAN: HANYA MENGAMBIL DARI DAFTAR MANUAL UNTUK MENGHINDARI DATA LAMA DARI DB
        $all_rs = collect($list_rs_manual)->unique()->values()->all();
        
        $list_bulan = $list_bulan ?? [];
    @endphp

    <div class="min-h-screen bg-gray-50 pb-12">
        <header class="bg-red-700 shadow-lg sticky top-0 z-10">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <h1 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-chart-line"></i> Dashboard Analisis Berkas
                </h1>
                
                <a href="{{ route('berkas.create') }}" class="bg-white hover:bg-red-50 text-red-700 font-semibold py-2 px-4 rounded-lg shadow transition duration-150 flex items-center gap-2 cursor-pointer z-20 relative">
                    <i class="fas fa-plus"></i> Input Berkas
                </a>
            </div>
        </header>

        <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 space-y-8">
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm relative mb-6">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white p-6 rounded-xl card-shadow">
                <h2 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2 flex items-center gap-2">
                    <i class="fas fa-filter text-gray-500"></i> Filter Data
                </h2>
                <form method="GET" action="{{ route('dashboard') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end" id="filter-form">
                    
                    <div class="md:col-span-6 relative">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Cari Rumah Sakit</label>
                        <div class="relative group">
                            <i class="fas fa-hospital absolute left-3 top-3 text-gray-400 z-10 pointer-events-none"></i>
                            <input type="text" id="input-rs" name="rumah_sakit" value="{{ $filter_rs }}" 
                                   class="pl-10 w-full rounded-lg border-gray-300 shadow-sm p-2 border focus:ring-2 focus:ring-red-200 focus:border-red-500 transition cursor-text bg-white" 
                                   autocomplete="off" placeholder="">
                            <i class="fas fa-chevron-down absolute right-3 top-3.5 text-gray-400 pointer-events-none text-xs"></i>
                            <ul id="dropdown-rs" class="hidden absolute z-50 left-0 w-full bg-white border border-gray-200 rounded-lg shadow-xl mt-1 max-h-60 overflow-y-auto"></ul>
                        </div>
                    </div>
                    
                    <div class="md:col-span-4">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Pilih Bulan</label>
                        <select name="bulan" class="w-full rounded-lg border-gray-300 shadow-sm p-2 border focus:ring-2 focus:ring-red-200 focus:border-red-500 transition bg-white cursor-pointer">
                            <option value=""> </option> 
                            <option value="">Semua Bulan</option>
                            @foreach ($list_bulan as $bulan)
                                <option value="{{ $bulan['value'] }}" {{ ($filter_bulan == $bulan['value']) ? 'selected' : '' }}>
                                    {{ $bulan['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="md:col-span-2 flex space-x-2">
                        <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-2 rounded-lg shadow transition duration-150 flex items-center justify-center" title="Tampilkan Data">
                            <i class="fas fa-search"></i> 
                        </button>
                        <a href="{{ route('dashboard') }}" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-600 font-medium py-2 rounded-lg transition duration-150 flex items-center justify-center shadow-sm" title="Reset Filter">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl card-shadow lg:col-span-2 flex flex-col">
                    <h3 class="text-lg font-semibold text-gray-800 mb-6">Analisis Penyelesaian</h3>
                    <div class="flex-grow flex items-center justify-center relative" style="min-height: 300px;">
                        @if ($data_statistik['total_berkas'] > 0)
                            <canvas id="pieChart"></canvas>
                        @else
                            <div class="text-center text-gray-400">
                                <i class="fas fa-chart-pie text-6xl mb-3 opacity-20"></i>
                                <p>Tidak ada data untuk ditampilkan</p>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="lg:col-span-1 border-l pl-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Ringkasan Filter</h3>
                    <div class="space-y-4">
                        <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
                            <p class="text-sm font-medium text-gray-600">Total Berkas Diproses</p>
                            <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $data_statistik['total_berkas'] }}</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                            <p class="text-sm font-medium text-gray-600">Berkas Dibayarkan</p>
                            <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $data_statistik['selesai'] }}</p>
                            <p class="text-sm text-gray-500 mt-1">Berkas</p>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg border-l-4 border-yellow-500">
                            <p class="text-sm font-medium text-gray-600">Berkas Belum Selesai</p>
                            <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $data_statistik['belum_selesai'] }}</p>
                            <p class="text-sm text-gray-500 mt-1">Berkas</p>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle text-red-600"></i> Status Urgensi Berkas (Belum Selesai)
                </h2>
                
                @if (collect($berkas_belum_selesai_fifo)->isEmpty())
                    <div class="bg-white rounded-xl p-12 text-center card-shadow">
                        <i class="fas fa-clipboard-check text-green-500 text-5xl mb-4"></i>
                        <p class="text-gray-500 text-lg">Luar biasa! Tidak ada antrian berkas saat ini.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach ($berkas_belum_selesai_fifo as $index => $berkas)
                            @php
                                $tanggalMasuk = \Carbon\Carbon::parse($berkas->tanggal_masuk);
                                $hariBerjalan = $tanggalMasuk->diffInDays(now());
                                
                                if ($hariBerjalan > 7) {
                                    $statusColor = 'red'; $statusText = 'KRITIS';
                                    $statusMessage = "Telat {$hariBerjalan} Hari";
                                    $borderClass = 'border-red-500 border-l-4'; $bgHeader = 'bg-red-50';
                                } elseif ($hariBerjalan >= 3) {
                                    $statusColor = 'yellow'; $statusText = 'WASPADA';
                                    $statusMessage = "Sudah {$hariBerjalan} Hari";
                                    $borderClass = 'border-yellow-500 border-l-4'; $bgHeader = 'bg-yellow-50';
                                } else {
                                    $statusColor = 'blue'; $statusText = 'BARU';
                                    $statusMessage = "Baru {$hariBerjalan} Hari";
                                    $borderClass = 'border-blue-500 border-l-4'; $bgHeader = 'bg-blue-50';
                                }
                            @endphp

                            <div class="bg-white rounded-xl card-shadow overflow-hidden flex flex-col hover-scale {{ $borderClass }}">
                                <div class="{{ $bgHeader }} px-5 py-3 border-b border-gray-100 flex justify-between items-center">
                                    <div class="flex items-center gap-2">
                                        <span class="bg-white text-gray-600 text-xs font-bold px-2 py-1 rounded border shadow-sm">#{{ $index + 1 }}</span>
                                        <span class="text-xs font-bold px-2 py-1 rounded text-white bg-{{ $statusColor }}-500 {{ $statusColor == 'red' ? 'urgent-pulse' : '' }}">{{ $statusText }}</span>
                                    </div>
                                    <span class="text-xs text-{{ $statusColor }}-700 font-bold flex items-center gap-1">
                                        <i class="far fa-clock"></i> {{ $statusMessage }}
                                    </span>
                                </div>
                                <div class="p-5 flex-grow">
                                    <div class="mb-4">
                                        <div class="text-xs text-gray-500 mb-1 flex items-center gap-1">
                                            <i class="far fa-calendar-alt"></i> Masuk: {{ $tanggalMasuk->isoFormat('D MMM Y') }}
                                        </div>
                                        <h3 class="text-lg font-bold text-gray-800 leading-tight mb-1">{{ $berkas->nama_korban }}</h3>
                                        <div class="flex items-center text-sm text-gray-600 gap-2 mt-2">
                                            <i class="far fa-hospital text-red-400"></i>
                                            <span class="truncate font-medium">{{ $berkas->rumah_sakit }}</span>
                                        </div>
                                    </div>
                                    <div class="text-xs text-gray-500 bg-gray-50 p-2 rounded border border-gray-100 mb-4">
                                        <span class="font-semibold block mb-1 text-gray-400">No. Laporan Polisi:</span>
                                        <span class="font-mono text-gray-700 break-all">{{ $berkas->no_lp ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="bg-gray-50 px-5 py-3 border-t border-gray-100">
                                    <form action="{{ route('berkas.update_status', $berkas->id) }}" method="POST" onsubmit="return confirm('Konfirmasi penyelesaian berkas?');">
                                        @csrf @method('PUT')
                                        <div class="flex flex-col gap-2">
                                            <label class="text-xs text-gray-500 font-semibold">Tanggal Diselesaikan:</label>
                                            <div class="flex gap-2">
                                                <div class="relative flex-grow">
                                                    <input type="date" name="tanggal_selesai" value="{{ date('Y-m-d') }}" 
                                                           class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-{{ $statusColor }}-500 focus:ring focus:ring-{{ $statusColor }}-200 px-2 py-1.5">
                                                </div>
                                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-1.5 rounded-md shadow-sm transition flex items-center gap-1">
                                                    <i class="fas fa-check"></i> Simpan
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div id="modal-detail" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50 backdrop-blur-sm transition-opacity">
                <div class="bg-white rounded-2xl w-full max-w-4xl p-0 shadow-2xl transform scale-95 transition-transform duration-200" id="modal-panel">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-2xl">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2" id="modal-title"><i class="fas fa-list"></i> Detail Berkas</h3>
                        <button onclick="closeModal()" class="text-gray-400 hover:text-red-500 transition text-xl w-8 h-8 flex items-center justify-center rounded-full hover:bg-red-50">&times;</button>
                    </div>
                    <div id="modal-content" class="p-6 overflow-y-auto max-h-[70vh]"></div>
                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl text-right">
                         <button onclick="closeModal()" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium py-2 px-4 rounded-lg transition shadow-sm">Tutup</button>
                    </div>
                </div>
            </div>

            <div id="app-data" 
                 data-all-rs="{{ json_encode($all_rs) }}"
                 data-statistik="{{ json_encode($data_statistik) }}" 
                 data-belum-selesai="{{ json_encode($berkas_belum_selesai_fifo) }}"
                 data-selesai="{{ json_encode($berkas_selesai) }}" 
                 class="hidden">
            </div>
        </main>
    </div>

<script>
    const appDataElement = document.getElementById('app-data');
    const allRS = JSON.parse(appDataElement.getAttribute('data-all-rs'));
    const dataStatistik = JSON.parse(appDataElement.getAttribute('data-statistik'));
    const dataBelumSelesai = JSON.parse(appDataElement.getAttribute('data-belum-selesai'));
    const dataSelesai = JSON.parse(appDataElement.getAttribute('data-selesai'));
    
    const updateStatusUrl = "{{ url('/berkas/status') }}";
    const csrfToken = "{{ csrf_token() }}";

    // --- CUSTOM DROPDOWN LOGIC ---
    const inputRs = document.getElementById('input-rs');
    const dropdownRs = document.getElementById('dropdown-rs');

    function renderDropdown(items) {
        dropdownRs.innerHTML = '';
        if (items.length === 0) {
            dropdownRs.innerHTML = '<li class="px-4 py-3 text-sm text-gray-500 italic bg-white">Tidak ditemukan</li>';
        } else {
            items.forEach(rs => {
                const li = document.createElement('li');
                li.className = 'px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 cursor-pointer transition border-b border-gray-100 last:border-none';
                li.textContent = rs;
                li.onclick = () => {
                    inputRs.value = rs;
                    dropdownRs.classList.add('hidden');
                };
                dropdownRs.appendChild(li);
            });
        }
    }

    inputRs.addEventListener('focus', () => {
        renderDropdown(allRS);
        dropdownRs.classList.remove('hidden');
    });

    inputRs.addEventListener('input', (e) => {
        const keyword = e.target.value.toLowerCase();
        const filtered = allRS.filter(rs => rs.toLowerCase().includes(keyword));
        renderDropdown(filtered);
        dropdownRs.classList.remove('hidden');
    });

    document.addEventListener('click', (e) => {
        if (!inputRs.contains(e.target) && !dropdownRs.contains(e.target)) {
            dropdownRs.classList.add('hidden');
        }
    });

    // --- CHART LOGIC ---
    if (dataStatistik.total_berkas > 0) {
        const ctx = document.getElementById('pieChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut', 
            data: {
                labels: ['Selesai', 'Belum Selesai'],
                datasets: [{
                    data: [dataStatistik.selesai, dataStatistik.belum_selesai],
                    backgroundColor: ['rgba(34, 197, 94, 0.8)', 'rgba(234, 179, 8, 0.8)'],
                    borderColor: ['#ffffff', '#ffffff'],
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%', 
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } },
                onClick: (e, elements) => {
                    if (elements.length > 0) {
                        const index = elements[0].index;
                        index === 0 ? showDetailModal(dataSelesai, 'Riwayat Berkas Dibayarkan', false) : showDetailModal(dataBelumSelesai, 'Antrian Berkas Belum Selesai', true);
                    }
                }
            }
        });
    }

    function showDetailModal(data, title, showAction) {
        const modal = document.getElementById('modal-detail');
        const modalPanel = document.getElementById('modal-panel');
        const content = document.getElementById('modal-content');
        document.getElementById('modal-title').innerHTML = `<i class="fas fa-list mr-2"></i> ${title}`;
        
        if (data.length === 0) {
            content.innerHTML = '<div class="text-center py-10 text-gray-500">Tidak ada data.</div>';
        } else {
            let thAction = showAction ? '<th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 bg-gray-50">Tgl Selesai</th><th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 bg-gray-50">Aksi</th>' : '<th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 bg-gray-50">Diselesaikan</th>';
            
            let html = `<div class="overflow-x-auto rounded-lg border border-gray-200"><table class="min-w-full divide-y divide-gray-200"><thead><tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 bg-gray-50">No</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 bg-gray-50">Tgl Masuk</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 bg-gray-50">Korban</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 bg-gray-50">RS</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 bg-gray-50">No. LP</th>
                ${thAction}</tr></thead><tbody class="bg-white divide-y divide-gray-200">`;

            data.forEach((berkas, i) => {
                let tglMasuk = new Date(berkas.tanggal_masuk).toLocaleDateString('id-ID', {day:'numeric', month:'short', year:'numeric'});
                let rowAdd = '';
                if(showAction) {
                    let today = new Date().toISOString().split('T')[0];
                    rowAdd = `<td class="px-4 py-3"><input type="date" name="tanggal_selesai" value="${today}" class="border-gray-300 rounded text-xs w-32" form="f-${berkas.id}"></td>
                              <td class="px-4 py-3"><form id="f-${berkas.id}" action="${updateStatusUrl}/${berkas.id}" method="POST" onsubmit="return confirm('Selesaikan?');">
                              <input type="hidden" name="_token" value="${csrfToken}"><input type="hidden" name="_method" value="PUT">
                              <button class="bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-1.5 px-3 rounded">Simpan</button></form></td>`;
                } else {
                    let tglSelesai = berkas.tanggal_selesai ? new Date(berkas.tanggal_selesai).toLocaleDateString('id-ID', {day:'numeric', month:'short', year:'numeric'}) : '-';
                    rowAdd = `<td class="px-4 py-3 text-xs font-medium text-green-600">${tglSelesai}</td>`;
                }
                html += `<tr class="hover:bg-gray-50"><td class="px-4 py-3 text-xs text-gray-500">${i+1}</td><td class="px-4 py-3 text-xs text-gray-500">${tglMasuk}</td><td class="px-4 py-3 text-sm font-medium text-gray-800">${berkas.nama_korban}</td><td class="px-4 py-3 text-xs text-gray-500">${berkas.rumah_sakit}</td><td class="px-4 py-3 text-xs text-gray-500 font-mono">${berkas.no_lp ?? '-'}</td>${rowAdd}</tr>`;
            });
            content.innerHTML = html + '</tbody></table></div>';
        }
        modal.classList.remove('hidden'); modal.classList.add('flex');
        setTimeout(() => { modalPanel.classList.remove('scale-95'); modalPanel.classList.add('scale-100'); }, 10);
    }

    function closeModal() {
        const m = document.getElementById('modal-detail'), p = document.getElementById('modal-panel');
        p.classList.remove('scale-100'); p.classList.add('scale-95');
        setTimeout(() => { m.classList.add('hidden'); m.classList.remove('flex'); }, 150);
    }
</script>
</body>
</html>