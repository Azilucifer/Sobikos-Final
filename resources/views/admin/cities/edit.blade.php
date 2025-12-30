@extends('layouts.admin')

@section('header')
    Edit City: {{ $city->name }}
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if ($errors->any())
                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                            <strong class="font-bold">Whoops!</strong>
                            <span class="block sm:inline">Please fix the errors below.</span>
                            <ul class="mt-2 list-disc list-inside text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('cities.update', $city) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-5">
                            <label for="name" class="block text-sm font-bold mb-2">City Name</label>
                            <input type="text" name="name" id="name" 
                                   value="{{ old('name', $city->name) }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                                   required>
                        </div>

                        <div class="flex items-center gap-4 mt-8">
                            <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition">
                                UPDATE CITY
                            </button>
                            <a href="{{ route('cities.index') }}" class="text-gray-500 hover:text-gray-700 font-bold">Cancel</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection