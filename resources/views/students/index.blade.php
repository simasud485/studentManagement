@extends('layouts.app')
@section('title', 'Students')

@section('content')
    <section class="p-4">
        <div class="">
            {{-- Heading --}}
            <h2 class="text-3xl font-bold text-[#005bb5] text-center mb-6">Students</h2>

            {{-- Search Form --}}
            <form action={{ URL('student') }} method="GET">
                <div class="flex justify-center mb-5 space-x-2">
                    <input type="text" placeholder="Search" id="search" name="search" value="{{ request('search') }}"
                        class="p-2 w-full max-w-lg border border-gray-300 rounded-l-md focus:ring-[#005bb5] focus:border-[#005bb5]">

                    <button type="submit"
                        class="px-4 py-2 bg-[#005bb5] text-white font-semibold hover:bg-[#004080] rounded-none">Search</button>

                    <a href="{{ URL('student/add') }}"
                        class="px-4 py-2 bg-green-600 text-white font-semibold hover:bg-green-700 flex items-center">
                        Add Student
                    </a>
                </div>

            </form>
        </div>
        {{-- Data Table --}}
        <div class="overflow-x-auto shadow-md">
            <table class="w-full border border-black border-collapse">
                <thead>
                    <tr class="hover:bg-[#f5f5f5] even:bg-[#f2f2f2]">
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">ID</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Image</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Name</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Email</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Age</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Date of Birth</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Gender</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Score</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr class="hover:bg-[#f5f5f5] even:bg-[#f2f2f2]]">
                            <td class="p-3 border border-black">{{ $student->id }}</td>
                            {{-- New Image Column --}}
                            <td class="p-2 border border-black text-center">
                                @if ($student->image)
                                    <img src="{{ asset('storage/' . $student->image) }}" alt="Profile"
                                        class="w-12 h-12 rounded-md object-cover mx-auto border border-gray-300">
                                @else
                                    <div
                                        class="w-12 h-12 rounded-md bg-gray-200 flex items-center justify-center mx-auto border border-gray-300">
                                        <span class="text-gray-400 text-xs">No Image</span>
                                    </div>
                                @endif
                            </td>
                            <td class="p-3 border border-black">{{ $student->name }}</td>
                            <td class="p-3 border border-black">{{ $student->email }}</td>
                            <td class="p-3 border border-black">{{ $student->age }}</td>
                            <td class="p-3 border border-black">{{ $student->date_of_birth }}</td>
                            <td class="p-3 border border-black">{{ $student->gender }}</td>
                            <td class="p-3 border border-black">{{ $student->score }}</td>
                            <td class="p-3 border border-black space-x-2 whitespace-nowrap">

                                {{-- Edit Button --}}
                                {{-- @can('updateStudents', $student) --}}
                                <a href="{{ URL('student/edit', $student->id) }}"
                                    class="bg-[#4CAF50] hover:bg-[#45a049] text-white font-semibold py-1 px-2 rounded text-sm inline-block">
                                    Edit
                                </a>
                                {{-- @endcan --}}

                                {{-- Delete Button --}}
                                <form action="{{ URL('student/delete', $student->id) }}" method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm('Are you sure you want to delete this student')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-[#f44336] hover:bg-[#da190b] text-white font-semibold py-1 px-2 rounded text-sm">
                                        Delete
                                    </button>
                                </form>
                                {{-- @endcan --}}
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
            {{-- Pagination Footer --}}
            {{-- Use p-4 for padding inside the container and ensure margin-top for separation --}}
            <div class="paginationDiv bg-white p-4 border-t border-gray-200 mx-auto max-w-7xl">
                <div class="flex justify-center items-center">
                    {{ $students->links() }}
                </div>
            </div>
        </div>
    </section>
@endsection


@section('scripts')
    <script></script>
@endsection
