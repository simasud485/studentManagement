@extends('layouts.app')
@section('title', 'Edit Student')

@section('content')
    <section class="p-4">
        <div class="max-w-2xl mx-auto mt-10 bg-white shadow-lg rounded-lg overflow-hidden border border-gray-200">
            {{-- Header --}}
            <div class="bg-[#005bb5] p-4">
                <h2 class="text-xl font-semibold text-white text-center">Edit Student Details</h2>
            </div>

            {{-- Form --}}
            <form action="{{ URl('student/update', $student->id) }}" method="POST" enctype="multipart/form-data"
                class="p-6 space-y-4">
                @csrf
                {{-- @method('PUT') --}}

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Name --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" name="name" value="{{ old('name', $student->name) }}" required
                            class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ old('email', $student->email) }}" required
                            class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    {{-- Age --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Age</label>
                        <input type="number" name="age" value="{{ old('age', $student->age) }}" required
                            class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    {{-- Date of Birth --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
                        <input type="date" name="date_of_birth"
                            value="{{ old('date_of_birth', $student->date_of_birth) }}" required
                            class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    {{-- Gender --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                        <div class="flex items-center space-x-6 mt-3">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="gender" value="m"
                                    {{ old('gender', $student->gender) == 'm' ? 'checked' : '' }}
                                    class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Male</span>
                            </label>
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="radio" name="gender" value="f"
                                    {{ old('gender', $student->gender) == 'f' ? 'checked' : '' }}
                                    class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Female</span>
                            </label>
                        </div>
                    </div>

                    {{-- Score --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Score</label>
                        <input type="number" step="0.01" name="score" value="{{ old('score', $student->score) }}"
                            required
                            class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Student Photo</label>

                        <div class="my-2">
                            @if ($student->image)
                                <p class="text-xs text-gray-500 mb-1">Current Image:</p>
                                <img src="{{ asset('storage/' . $student->image) }}" alt="Current Student Photo"
                                    class="w-32 h-32 object-cover rounded-md border border-gray-300">
                            @else
                                <div
                                    class="w-32 h-32 bg-gray-100 flex items-center justify-center rounded-md border border-dashed border-gray-300">
                                    <span class="text-gray-400 text-xs">No image uploaded</span>
                                </div>
                            @endif
                        </div>

                        <input type="file" name="image" accept="image/*"
                            class="mt-1 block w-full text-sm text-gray-500
                  file:mr-4 file:py-2 file:px-4
                  file:rounded-md file:border-0
                  file:text-sm file:font-semibold
                  file:bg-blue-50 file:text-blue-700
                  hover:file:bg-blue-100
                  border border-gray-300 rounded-md shadow-sm">

                        @error('image')
                            <p class="mt-2 text-sm text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-4 flex space-x-3">
                    <a href="{{ url('student') }}"
                        class="w-1/3 bg-gray-500 text-white font-bold py-2 px-4 rounded hover:bg-gray-600 transition duration-200 text-center">
                        Cancel
                    </a>
                    <button type="submit"
                        class="w-2/3 bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition duration-200">
                        Update Student
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
