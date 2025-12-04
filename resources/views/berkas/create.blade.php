<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Berkas Baru - Jasa Raharja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .flatpickr-input[readonly] {
            background-color: white; 
            cursor: pointer;
        }
        /* Scrollbar Dropdown */
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background-color: transparent; }
        
        /* --- CSS CUSTOM FLATPICKR (TEMA BIRU & GAYA) --- */

        /* 1. Panah Navigasi Bulan (Kiri/Kanan) menjadi Tipis */
        .flatpickr-prev-month,
        .flatpickr-next-month {
            font-weight: normal !important; 
        }
        .flatpickr-prev-month svg,
        .flatpickr-next-month svg {
            stroke-width: 2; 
            width: 14px;
        }

        /* 2. Panah Tahun (Atas/Bawah) - Muncul saat Hover */
        .flatpickr-current-month .numInputWrapper span.arrowUp,
        .flatpickr-current-month .numInputWrapper span.arrowDown {
            opacity: 0; 
            transition: opacity 0.2s ease; 
        }
        .flatpickr-current-month .numInputWrapper:hover span.arrowUp,
        .flatpickr-current-month .numInputWrapper:hover span.arrowDown {
            opacity: 1;
        }
        .flatpickr-current-month .numInputWrapper input.cur-year {
            font-weight: normal;
        }

        /* 3. TEMA BIRU TOTAL */
        .flatpickr-day.selected, 
        .flatpickr-day.startRange, 
        .flatpickr-day.endRange, 
        .flatpickr-day.selected.inRange, 
        .flatpickr-day.startRange.inRange, 
        .flatpickr-day.endRange.inRange, 
        .flatpickr-day.selected:focus, 
        .flatpickr-day.startRange:focus, 
        .flatpickr-day.endRange:focus, 
        .flatpickr-day.selected:hover, 
        .flatpickr-day.startRange:hover, 
        .flatpickr-day.endRange:hover, 
        .flatpickr-day.selected.prevMonthDay, 
        .flatpickr-day.startRange.prevMonthDay, 
        .flatpickr-day.endRange.prevMonthDay, 
        .flatpickr-day.selected.nextMonthDay, 
        .flatpickr-day.startRange.nextMonthDay, 
        .flatpickr-day.endRange.nextMonthDay {
            background: #1d4ed8 !important; 
            border-color: #1d4ed8 !important;
        }

        .flatpickr-day.today {
            border-color: #1d4ed8 !important;
        }
        .flatpickr-day.today:hover {
            background: #1d4ed8 !important;
            color: white !important;
        }

        /* 4. DROPDOWN BULAN */
        .flatpickr-monthDropdown-months {
            font-weight: normal !important;
            background-color: transparent !important;
            accent-color: #1d4ed8; 
        }
        .flatpickr-monthDropdown-months:hover {
            background-color: #f3f4f6 !important; 
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    
    @php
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
        $all_rs = collect($list_rs_manual)->unique()->values()->all();
    @endphp

    <header class="bg-blue-700 shadow-lg">
        <div class="max-w-3xl mx-auto py-4 px-6">
            <h1 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fas fa-file-medical"></i> Pengajuan Berkas Baru
            </h1>
        </div>
    </header>

    <main class="max-w-3xl mx-auto py-8 px-6">
        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1 mb-6 transition">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>

        <div class="bg-white rounded-xl shadow-md p-8 border border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">Rincian Berkas Diterima</h2>

            <form action="{{ route('berkas.store') }}" method="POST" autocomplete="off">
                @csrf
                
                <div class="mb-5">
                    {{-- LABEL: text-sm (Tetap) --}}
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Korban</label>
                    {{-- INPUT: text-xs (Diperkecil) --}}
                    <input type="text" name="nama_korban" required placeholder="" 
                           class="w-full rounded-lg border-gray-200 border p-2.5 focus:ring-2 focus:ring-blue-200 focus:border-blue-500 transition outline-none shadow-sm text-xs">
                </div>

                {{-- KOLOM BARU: ASAL BERKAS --}}
                <div class="mb-5">
                    {{-- LABEL: text-sm (Tetap) --}}
                    <label class="block text-sm font-medium text-gray-700 mb-1">Asal Berkas</label>
                    {{-- INPUT: text-xs (Diperkecil) --}}
                    <input type="text" name="asal_berkas" required placeholder="" 
                           class="w-full rounded-lg border-gray-200 border p-2.5 focus:ring-2 focus:ring-blue-200 focus:border-blue-500 transition outline-none shadow-sm text-xs">
                </div>
                {{-- AKHIR KOLOM BARU --}}

                <div class="mb-5 relative">
                    {{-- LABEL: text-sm (Tetap) --}}
                    <label class="block text-sm font-medium text-gray-700 mb-1">Rumah Sakit Pengirim</label>
                    <div class="relative group">
                        {{-- INPUT: text-xs (Diperkecil) --}}
                        <input type="text" id="input-rs" name="rumah_sakit" required placeholder="" autocomplete="off"
                               class="w-full rounded-lg border-gray-200 border p-2.5 pl-10 focus:ring-2 focus:ring-blue-200 focus:border-blue-500 transition outline-none shadow-sm cursor-text bg-white text-xs">
                        
                        <i class="fas fa-hospital absolute left-3 top-2.5 text-gray-400 z-10"></i>
                        <i class="fas fa-chevron-down absolute right-3 top-2.5 text-gray-400 pointer-events-none text-xs"></i>

                        <ul id="dropdown-rs" class="hidden absolute z-50 w-full bg-white border border-gray-200 rounded-lg shadow-xl mt-1 overflow-hidden">
                            </ul>
                    </div>
                </div>

                {{-- Bagian 'Kelengkapan Berkas' --}}
                <div class="mb-5">
                    {{-- LABEL: text-sm (Tetap) --}}
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelengkapan Berkas</label>
                    <div class="relative group">
                        {{-- INPUT: text-xs (Diperkecil) --}}
                        <input type="text" id="input-kelengkapan" required placeholder="" readonly
                               class="w-full rounded-lg border-gray-200 border p-2.5 pl-10 focus:ring-2 focus:ring-blue-200 focus:border-blue-500 transition outline-none shadow-sm cursor-pointer bg-white text-xs">
                        
                        <input type="hidden" name="kelengkapan_berkas" id="real-kelengkapan">

                        <i class="fas fa-clipboard-check absolute left-3 top-2.5 text-gray-400 z-10"></i>
                        <i class="fas fa-chevron-down absolute right-3 top-2.5 text-gray-400 pointer-events-none text-xs"></i>

                        <ul id="dropdown-kelengkapan" class="hidden absolute z-50 w-full bg-white border border-gray-200 rounded-lg shadow-xl mt-1 overflow-hidden">
                            <li class="px-4 py-2 text-sm text-gray-700 hover:text-blue-700 cursor-pointer transition border-b border-gray-100" onclick="pilihKelengkapan('Belum Lengkap')">Belum Lengkap</li>
                            <li class="px-4 py-2 text-sm text-gray-700 hover:text-blue-700 cursor-pointer transition border-b border-gray-100" onclick="pilihKelengkapan('Belum Survei')">Belum Survei</li>
                        </ul>
                    </div>
                </div>

                <div class="mb-5">
                    {{-- LABEL: text-sm (Tetap) --}}
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Laporan Polisi (No. LP)</label>
                    {{-- INPUT: text-xs (Diperkecil) --}}
                    <input type="text" name="no_lp" placeholder="" 
                           class="w-full rounded-lg border-gray-200 border p-2.5 focus:ring-2 focus:ring-blue-200 focus:border-blue-500 transition outline-none shadow-sm text-xs">
                </div>

                {{-- Bagian 'Tanggal Berkas Masuk' --}}
                <div class="mb-8">
                    {{-- LABEL: text-sm (Tetap) --}}
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Berkas Masuk</label>
                    <div class="relative">
                        {{-- INPUT: text-xs (Diperkecil) --}}
                        <input type="text" id="tanggal_flatpickr" name="tanggal_masuk" required placeholder=""
                               class="w-full rounded-lg border-gray-200 border p-2.5 pl-10 focus:ring-2 focus:ring-blue-200 focus:border-blue-500 transition outline-none shadow-sm cursor-pointer bg-white text-xs">
                        <i class="far fa-calendar-alt absolute left-3 top-2.5 text-gray-400 pointer-events-none"></i>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 rounded-lg shadow-lg hover:shadow-xl transition duration-200 flex justify-center items-center gap-2 transform active:scale-95">
                    <i class="fas fa-save"></i> SIMPAN BERKAS
                </button>
            </form>
        </div>
    </main>

    <div id="rs-data" data-list="{{ json_encode($all_rs) }}" class="hidden"></div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
    <script>
        // 1. Flatpickr Tanggal
        flatpickr("#tanggal_flatpickr", {
            locale: "id",
            dateFormat: "Y-m-d", // Format ke DB
            altInput: true,
            altFormat: "d-m-Y", // Format tampilan (03-12-2025)
            allowInput: true 
        });

        // 2. Custom Dropdown Rumah Sakit
        const rsDataElement = document.getElementById('rs-data');
        const rsList = JSON.parse(rsDataElement.getAttribute('data-list'));
        const inputRs = document.getElementById('input-rs');
        const dropdownRs = document.getElementById('dropdown-rs');

        function renderDropdownRS(items) {
            dropdownRs.innerHTML = '';
            if (items.length === 0) {
                const li = document.createElement('li');
                li.className = 'px-4 py-3 text-sm text-gray-500 italic bg-white cursor-pointer hover:bg-gray-50';
                li.textContent = `Gunakan "${inputRs.value}"`;
                li.onclick = () => { dropdownRs.classList.add('hidden'); };
                dropdownRs.appendChild(li);
            } else {
                items.forEach(rs => {
                    const li = document.createElement('li');
                    li.className = 'px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 cursor-pointer transition border-b border-gray-100 last:border-none bg-white';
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
            renderDropdownRS(rsList);
            dropdownRs.classList.remove('hidden');
        });

        inputRs.addEventListener('input', (e) => {
            const keyword = e.target.value.toLowerCase();
            const filtered = rsList.filter(rs => rs.toLowerCase().includes(keyword));
            renderDropdownRS(filtered);
            dropdownRs.classList.remove('hidden');
        });

        // 3. Custom Dropdown Kelengkapan Berkas
        const inputKelengkapan = document.getElementById('input-kelengkapan');
        const realKelengkapan = document.getElementById('real-kelengkapan');
        const dropdownKelengkapan = document.getElementById('dropdown-kelengkapan');

        inputKelengkapan.addEventListener('click', () => {
            dropdownKelengkapan.classList.toggle('hidden');
        });

        window.pilihKelengkapan = function(value) {
            inputKelengkapan.value = value;
            realKelengkapan.value = value;
            dropdownKelengkapan.classList.add('hidden');
        };

        document.addEventListener('click', (e) => {
            if (!inputRs.contains(e.target) && !dropdownRs.contains(e.target)) {
                dropdownRs.classList.add('hidden');
            }
            if (!inputKelengkapan.contains(e.target) && !dropdownKelengkapan.contains(e.target)) {
                dropdownKelengkapan.classList.add('hidden');
            }
        });
    </script>
</body>
</html>