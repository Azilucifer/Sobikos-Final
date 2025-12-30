@extends('layouts.front')

@section('content')
<div class="max-w-xl mx-auto px-4 py-12">
    
    {{-- ALERT ERROR (Validasi) --}}
    @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
            <p class="font-bold">Perhatian</p>
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ALERT SUKSES --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
            <p class="font-bold">Berhasil</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Edit Profil</h1>
        <p class="text-gray-500 mb-6">Perbarui data diri Anda di sini.</p>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH') {{-- Pakai PATCH sesuai route --}}

            {{-- PREVIEW AVATAR --}}
            <div class="flex justify-center mb-6">
                @if(Auth::user()->avatar)
                    <img src="{{ Storage::url(Auth::user()->avatar) }}" class="w-24 h-24 rounded-full object-cover border-4 border-blue-100 shadow-sm">
                @else
                    <div class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center text-gray-400 text-3xl border-4 border-gray-50">
                        👤
                    </div>
                @endif
            </div>

            {{-- INPUT AVATAR (JANGAN REQUIRED) --}}
            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-700 mb-2">Ganti Foto Profil</label>
                <input type="file" name="avatar" class="w-full border border-gray-300 rounded-lg p-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" accept="image/*">
                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti foto. Max 2MB.</p>
            </div>

            {{-- INPUT NAMA (BARU) --}}
            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
            </div>

            {{-- INPUT EMAIL (BARU) --}}
            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
            </div>

            {{-- INPUT NO HP --}}
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">Nomor WhatsApp</label>
                <input type="number" name="phone_number" value="{{ old('phone_number', Auth::user()->phone_number) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="08123456789" required>
            </div>

            {{-- TOMBOL SIMPAN --}}
            <div class="flex flex-col gap-3">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-md transition transform hover:-translate-y-1">
                    SIMPAN PERUBAHAN
                </button>
                
                {{-- TOMBOL BATAL/KEMBALI --}}
                <a href="{{ route('front.index') }}" class="block w-full text-center text-gray-500 font-bold py-2 hover:text-gray-700">
                    Kembali ke Beranda
                </a>
            </div>

        </form>
    </div>
</div>
@endsection