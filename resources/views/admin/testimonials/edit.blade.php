@extends('layouts.admin')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Testimonial</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <form method="POST" action="{{ route('testimonials.update', $testimonial) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Select Boarding House</label>
                        <select name="boarding_house_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 bg-white" required>
                            @foreach($boardingHouses as $kos)
                                <option value="{{ $kos->id }}" {{ $kos->id == $testimonial->boarding_house_id ? 'selected' : '' }}>
                                    {{ $kos->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Reviewer Name</label>
                        <input type="text" name="name" value="{{ $testimonial->name }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Photo</label>
                        <div class="mb-2">
                            <img src="{{ Storage::url($testimonial->photo) }}" class="w-16 h-16 rounded-full object-cover">
                        </div>
                        <input type="file" name="photo" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Rating (1-5)</label>
                        <select name="rating" class="shadow border rounded w-full py-2 px-3 text-gray-700 bg-white" required>
                            @for($i=5; $i>=1; $i--)
                                <option value="{{ $i }}" {{ $testimonial->rating == $i ? 'selected' : '' }}>{{ $i }} Stars</option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Review Content</label>
                        <textarea name="content" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>{{ $testimonial->content }}</textarea>
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <a href="{{ route('testimonials.index') }}" class="text-gray-500 font-bold">Cancel</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update Testimonial</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection