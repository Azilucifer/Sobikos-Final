@extends('layouts.admin')

@section('header')
    Dashboard
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
            <div class="p-8 text-gray-900">
                
                {{-- Sapaan User --}}
                <h3 class="text-xl font-bold text-gray-800 mb-6">Welcome Back, {{ Auth::user()->name }}! 👋</h3>

                {{-- GRID 3 KOLOM --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    
                    {{-- === BARIS 1: ASET PROPERTI === --}}
                    <div class="p-6 bg-blue-50 rounded-2xl border border-blue-100 transition hover:shadow-md">
                        <div class="text-sm font-bold text-blue-500 mb-1">Total Kos</div>
                        <div class="text-3xl font-bold text-gray-900">{{ $totalKos }}</div>
                        <div class="text-xs text-blue-400 mt-2">Unit kos dikelola</div>
                    </div>

                    <div class="p-6 bg-indigo-50 rounded-2xl border border-indigo-100 transition hover:shadow-md">
                        <div class="text-sm font-bold text-indigo-500 mb-1">Total Kamar</div>
                        <div class="text-3xl font-bold text-gray-900">{{ $totalAllRooms }}</div>
                        <div class="text-xs text-indigo-400 mt-2">Jumlah pintu kamar</div>
                    </div>

                    <div class="p-6 bg-rose-50 rounded-2xl border border-rose-100 transition hover:shadow-md">
                        <div class="text-sm font-bold text-rose-500 mb-1">Status Kamar</div>
                        <div class="flex items-center gap-4 mt-2">
                            <div>
                                <div class="text-xs text-rose-400 font-semibold">Terisi</div>
                                <div class="text-2xl font-bold text-rose-600">{{ $occupiedRooms }}</div>
                            </div>
                            <div class="w-px h-8 bg-rose-200"></div>
                            <div>
                                <div class="text-xs text-rose-400 font-semibold">Kosong</div>
                                <div class="text-2xl font-bold text-green-600">{{ $availableRooms }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- === BARIS 2: KEUANGAN & TRANSAKSI === --}}
                    <div class="p-6 bg-yellow-50 rounded-2xl border border-yellow-100 transition hover:shadow-md">
                        <div class="text-sm font-bold text-yellow-600 mb-1">Total Transaksi</div>
                        <div class="text-3xl font-bold text-gray-900">{{ $totalTransactions }}</div>
                        <div class="text-xs text-yellow-500 mt-2">Riwayat booking</div>
                    </div>

                    <div class="p-6 bg-orange-50 rounded-2xl border border-orange-100 transition hover:shadow-md">
                        <div class="text-sm font-bold text-orange-600 mb-1">Butuh Konfirmasi</div>
                        <div class="text-3xl font-bold text-gray-900">{{ $pendingTransactions }}</div>
                        <div class="text-xs text-orange-500 mt-2">Transaksi status Pending</div>
                    </div>

                    <div class="p-6 bg-green-50 rounded-2xl border border-green-100 transition hover:shadow-md">
                        <div class="text-sm font-bold text-green-600 mb-1">Total Revenue</div>
                        <div class="text-3xl font-bold text-gray-900">
                            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                        </div>
                        <div class="text-xs text-green-500 mt-2">Pemasukan (Lunas)</div>
                    </div>

                </div>

                {{-- DAFTAR TRANSAKSI TERBARU (TABEL BAWAH) --}}
                <div class="border-t border-gray-100 pt-8">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-800">Booking Terbaru 🆕</h3>
                        <a href="{{ route('transactions.index') }}" class="text-sm text-indigo-600 hover:underline font-semibold">Lihat Semua &rarr;</a>
                    </div>

                    <div class="overflow-x-auto bg-white border border-gray-100 rounded-xl">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">Penyewa</th>
                                    <th class="px-6 py-3">Kamar</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3 text-right">Waktu Dibuat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestTransactions as $trx)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-6 py-4 font-medium text-gray-900">
                                            {{ $trx->name }}
                                            <div class="text-xs text-gray-400">{{ $trx->email }}</div>
                                        </td>
                                        <td class="px-6 py-4">{{ $trx->room->name }}</td>
                                        <td class="px-6 py-4">
                                            @if($trx->payment_status == 'paid')
                                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">Lunas</span>
                                            @elseif($trx->payment_status == 'pending')
                                                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-bold">Pending</span>
                                            @else
                                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold">Gagal</span>
                                            @endif
                                        </td>
                                        
                                        {{-- REVISI TANGGAL DI SINI --}}
                                        <td class="px-6 py-4 text-right">
                                            <div class="font-bold text-gray-700">{{ $trx->created_at->format('d M Y') }}</div>
                                            <div class="text-xs text-gray-400">
                                                Pukul {{ $trx->created_at->format('H:i') }}
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-6 py-8 text-center text-gray-400">Belum ada transaksi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection