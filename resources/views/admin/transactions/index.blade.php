@extends('layouts.admin')

@section('header')
    Daftar Transaksi Masuk
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="text-lg font-bold mb-6">Semua Pemesanan Kamar</h3>

                    <div class="relative overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">Kode</th>
                                    <th class="px-6 py-3">Penyewa</th>
                                    <th class="px-6 py-3">Kamar</th>
                                    <th class="px-6 py-3">Total</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions as $trx)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-6 py-4 font-bold font-mono">{{ $trx->code }}</td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-900">{{ $trx->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $trx->email }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $trx->boardingHouse->name }} - {{ $trx->room->name }}
                                    </td>
                                    <td class="px-6 py-4 font-bold text-blue-600">
                                        Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{-- LOGIKA LABEL STATUS (DIPERBAIKI) --}}
                                        @if($trx->payment_status == 'paid')
                                            @if($trx->payment_type == 'DP')
                                                <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-0.5 rounded border border-blue-200">
                                                    DP DITERIMA
                                                </span>
                                            @else
                                                <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-0.5 rounded border border-green-200">
                                                    LUNAS
                                                </span>
                                            @endif
                                        @elseif($trx->payment_status == 'pending')
                                            <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2.5 py-0.5 rounded border border-yellow-200">
                                                PENDING
                                            </span>
                                        @else
                                            <span class="bg-red-100 text-red-800 text-xs font-bold px-2.5 py-0.5 rounded border border-red-200">
                                                GAGAL
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('transactions.show', $trx) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold text-xs hover:bg-blue-700 transition shadow-sm">
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection