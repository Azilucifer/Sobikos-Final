@extends('layouts.admin')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Add Testimonial</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <form method="POST" action="{{ route('testimonials.store') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Select Boarding House</label>
                        <select name="boarding_house_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 bg-white" required>
                            <option value="">-- Select Kos --</option>
                            @foreach($boardingHouses as $kos)
                                <option value="{{ $kos->id }}">{{ $kos->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Reviewer Name</label>
                        <input type="text" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" placeholder="e.g. John Doe" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Photo</label>
                        <input type="file" name="photo" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                        <p class="text-gray-500 text-xs mt-1">Max: 10MB.</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Rating (1-5)</label>
                        <select name="rating" class="shadow border rounded w-full py-2 px-3 text-gray-700 bg-white" required>
                            <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                            <option value="4">⭐⭐⭐⭐ (4)</option>
                            <option value="3">⭐⭐⭐ (3)</option>
                            <option value="2">⭐⭐ (2)</option>
                            <option value="1">⭐ (1)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Review Content</label>
                        <textarea name="content" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required></textarea>
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <a href="{{ route('testimonials.index') }}" class="text-gray-500 font-bold">Cancel</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Save Testimonial</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection