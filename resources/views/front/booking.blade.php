<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Kamar - SobiKos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-gray-200 fixed w-full z-50 top-0 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ route('front.index') }}" class="text-2xl font-bold text-blue-800 hover:opacity-80 transition">
                SOBI<span class="text-yellow-400">KOS</span>
            </a>
            <span class="text-sm font-medium text-gray-500 flex items-center gap-1">
                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Secure Booking
            </span>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto mt-24 px-4 pb-10">
        
        {{-- SECTION ALERT ERROR --}}
        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm animate-pulse" role="alert">
                <p class="font-bold">Gagal Melanjutkan!</p>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        {{-- INFO KAMAR --}}
        <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8 border border-gray-100">
            <div class="flex flex-col md:flex-row">
                <img src="{{ Storage::url($boardingHouse->thumbnail) }}" class="w-full md:w-48 h-48 object-cover">
                <div class="p-6 flex flex-col justify-center">
                    <h2 class="text-xl font-bold text-gray-800">{{ $boardingHouse->name }}</h2>
                    <p class="text-gray-500 text-sm mb-2 flex items-center gap-1">
                        📍 {{ $boardingHouse->city->name }}
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded border border-blue-200">
                            {{ $room->name }}
                        </span>
                        <span class="bg-gray-100 text-gray-800 text-xs font-semibold px-2.5 py-0.5 rounded border border-gray-200">
                            {{ $room->room_type }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- FORM BOOKING --}}
        <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100 relative">
            
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-blue-50 rounded-full opacity-50 blur-xl"></div>
            <h3 class="text-lg font-bold mb-6 text-gray-800 border-b pb-3 relative z-10">Isi Data Pemesanan</h3>

            <form action="{{ route('front.booking.store', [$boardingHouse->slug, $room->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Info Penyewa --}}
                <div class="mb-5 bg-blue-50 p-4 rounded-xl border border-blue-100">
                    <p class="text-xs font-bold text-blue-500 uppercase tracking-wide mb-1">Data Penyewa</p>
                    <p class="font-bold text-gray-900 text-lg">{{ Auth::user()->name }}</p>
                    <p class="text-sm text-gray-600">{{ Auth::user()->email }}</p>
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nomor WhatsApp Aktif</label>
                    <input type="number" name="phone_number" 
                           class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 transition" 
                           placeholder="Contoh: 08123456789" 
                           value="{{ old('phone_number', Auth::user()->phone_number) }}" required>
                </div>

                <hr class="my-6 border-dashed">

                {{-- SECTION TANGGAL --}}
                <div class="grid grid-cols-2 gap-4 mb-2">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Mulai Ngekos</label>
                        {{-- UPDATED: Tambahkan value untuk menangkap start_date dari URL --}}
                        <input type="date" name="start_date" id="start_date"
                               class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 transition" 
                               value="{{ old('start_date', request('start_date')) }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Sampai Tanggal</label>
                        <input type="date" name="end_date" id="end_date"
                               class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 transition" 
                               required>
                    </div>
                </div>
                <p id="duration_info" class="text-sm text-blue-600 font-medium mb-6 bg-blue-50 inline-block px-3 py-1 rounded-lg hidden">
                    </p>

                <hr class="my-6 border-dashed">

                {{-- SECTION METODE PEMBAYARAN --}}
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-3">Metode Pembayaran</label>
                    <div class="flex flex-col gap-3">
                        <label class="flex items-center gap-3 border p-4 rounded-xl cursor-pointer hover:bg-gray-50 transition border-gray-200 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                            <input type="radio" name="payment_method" value="BNI" class="w-5 h-5 text-blue-600" required onclick="toggleProof(true)">
                            <div>
                                <span class="font-bold text-gray-800 block">Transfer Bank BNI</span>
                                <span class="text-xs text-gray-500">No. Rek: 1234-5678-90 (a.n Admin SobiKos)</span>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 border p-4 rounded-xl cursor-pointer hover:bg-gray-50 transition border-gray-200 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                            <input type="radio" name="payment_method" value="QRIS" class="w-5 h-5 text-blue-600" onclick="toggleProof(true)">
                            <div>
                                <span class="font-bold text-gray-800 block">QRIS (Gopay/OVO/Dana)</span>
                                <span class="text-xs text-gray-500">Scan kode QR saat pembayaran</span>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 border p-4 rounded-xl cursor-pointer hover:bg-gray-50 transition border-gray-200 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                            <input type="radio" name="payment_method" value="CASH" class="w-5 h-5 text-blue-600" onclick="toggleProof(false)">
                            <div>
                                <span class="font-bold text-gray-800 block">Bayar Tunai (Cash)</span>
                                <span class="text-xs text-gray-500">Bayar langsung di lokasi (Serah terima kunci)</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- SECTION TIPE BAYAR (DP/LUNAS) --}}
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-3">Opsi Pembayaran</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="payment_type" value="FULL" class="w-4 h-4 text-blue-600" checked>
                            <span class="text-gray-800 font-medium">Bayar Lunas</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="payment_type" value="DP" class="w-4 h-4 text-blue-600">
                            <span class="text-gray-800 font-medium">Uang Muka (DP 50%)</span>
                        </label>
                    </div>
                </div>

                {{-- UPLOAD BUKTI BAYAR --}}
                <div class="mb-6 hidden" id="proof_section">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Upload Bukti Pembayaran</label>
                    <input type="file" name="payment_proof" accept="image/*"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition border border-gray-300 rounded-lg cursor-pointer">
                    <p class="text-xs text-red-500 mt-1">*Wajib upload jika memilih Transfer/QRIS</p>
                </div>

                {{-- Total Harga --}}
                <div class="mb-8 p-5 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-xl border border-yellow-100 flex justify-between items-center shadow-sm">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Total Estimasi</p>
                        <p id="grand_total" class="text-2xl font-extrabold text-blue-900">
                            Rp 0
                        </p>
                    </div>
                    <div class="bg-white p-2 rounded-full shadow-sm">
                        <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1 flex justify-center items-center gap-2">
                    <span>AJUKAN SEWA SEKARANG</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                </button>
            </form>
        </div>
    </div>

    {{-- SCRIPT SAKTI (LOGIKA HARGA, TANGGAL, & DP) --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const durationInfo = document.getElementById('duration_info');
            const grandTotal = document.getElementById('grand_total');
            const proofSection = document.getElementById('proof_section');
            const paymentTypeRadios = document.querySelectorAll('input[name="payment_type"]');
            
            // Harga per bulan dari PHP
            const pricePerMonth = {{ $room->price_per_month }};
            const pricePerDay = pricePerMonth / 30; // Asumsi 1 bulan 30 hari

            function calculateTotal() {
                let start = new Date(startDateInput.value);
                let end = new Date(endDateInput.value);

                // Pastikan kedua tanggal terisi
                if (!isNaN(start) && !isNaN(end)) {
                    // Hitung selisih waktu
                    let diffTime = end - start;
                    let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
                    
                    // 1. LOGIKA FIX RP 0: Minimal 1 hari
                    if (diffDays < 1) {
                        diffDays = 1; 
                    }

                    // Tampilkan durasi
                    durationInfo.innerText = `Durasi Sewa: ${diffDays} Hari`;
                    durationInfo.classList.remove('hidden');

                    // Hitung Total Dasar
                    let total = Math.ceil(diffDays * pricePerDay);

                    // 2. LOGIKA DP 50%
                    let isDP = document.querySelector('input[name="payment_type"]:checked')?.value === 'DP';
                    if(isDP) {
                        total = total * 0.5; // Diskon 50%
                    }

                    // Tampilkan Rupiah
                    grandTotal.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
                }
            }

            // Expose function ke window biar bisa dipanggil onclick di HTML
            window.toggleProof = function(show) {
                if(show) {
                    proofSection.classList.remove('hidden');
                } else {
                    proofSection.classList.add('hidden');
                }
            }

            // Event Listeners
            startDateInput.addEventListener('change', calculateTotal);
            endDateInput.addEventListener('change', calculateTotal);
            
            // Update harga saat ganti tipe bayar (DP/Full)
            paymentTypeRadios.forEach(radio => {
                radio.addEventListener('change', calculateTotal);
            });

            // Jalankan saat load (Untuk fitur Perpanjang)
            if(startDateInput.value) {
                // Jika tanggal selesai masih kosong, user harus isi dulu atau kita biarkan logic calculateTotal nunggu
                // Tapi kalau mau langsung hitung (misal tanggal selesai auto-fill), tambahkan logic disini.
                // Saat ini kita biarkan user isi tanggal selesai.
                if(endDateInput.value) {
                    calculateTotal();
                }
            }
        });
    </script>
</body>
</html>