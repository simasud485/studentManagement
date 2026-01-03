@extends('layouts.app_custom')

@section('head')
    <title>Students</title>
@endsection

{{-- No @section('styles') needed as all styles are utility classes --}}

@section('content')
    <section class="p-4">
        {{-- Success Alert --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- Heading --}}
        <h2 class="text-3xl font-bold text-[#005bb5] text-center mb-6">Students</h2>

        {{-- Search and Add Form --}}
        <form action={{ URL('student') }} method="GET">
            <div class="flex justify-center mb-5">
                <input type="text" placeholder="Search" id="search" name="search" value="{{ request('search') }}"
                    class="p-2 w-full max-w-lg border border-gray-300 rounded-l-md focus:ring-[#005bb5] focus:border-[#005bb5]">

                <button type="submit"
                    class="px-4 py-2 bg-[#005bb5] text-white font-semibold hover:bg-[#004080] rounded-none">
                    Search
                </button>

                <a class="px-4 py-2 bg-[#005bb5] text-white font-semibold hover:bg-[#004080] rounded-r-md ml-3 whitespace-nowrap"
                    href="{{ URL('student/add') }}">
                    Add Student
                </a>
            </div>
        </form>

        {{-- Data Table --}}
        <div class="overflow-x-auto">
            <table class="w-full border-collapse shadow-md rounded-lg">
                <thead>
                    <tr class="border-b border-black">
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Image</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Name</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Email</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Age</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Date of Birth</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Gender</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black">Score</th>
                        <th class="p-3 text-left bg-[#005bb5] text-white border border-black last:rounded-tr-lg">Actions
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr class="border border-black hover:bg-[#f5f5f5] even:bg-[#f2f2f2]">
                            <td class="p-3 border border-black">
                                @if (count($student->images) > 0)
                                    <img src="{{ asset('storage/' . $student->images->first()->path) }}" width="150"
                                        class="max-w-xs h-auto">
                                @endif
                            </td>
                            <td class="p-3 border border-black">{{ $student->name }}</td>
                            <td class="p-3 border border-black">{{ $student->email }}</td>
                            <td class="p-3 border border-black">{{ $student->age }}</td>
                            <td class="p-3 border border-black">{{ $student->date_of_birth }}</td>
                            <td class="p-3 border border-black">{{ $student->gender }}</td>
                            <td class="p-3 border border-black">{{ $student->score }}</td>
                            <td class="p-3 border-t border-b border-black space-x-2 whitespace-nowrap">

                                {{-- Edit Button --}}
                                @can('updateStudents', $student)
                                    <a href="{{ URL('student/edit', $student->id) }}"
                                        class="bg-[#4CAF50] hover:bg-[#45a049] text-white font-semibold py-1 px-2 rounded text-sm inline-block">
                                        Edit
                                    </a>
                                @endcan

                                {{-- Delete Button --}}
                                @can('teachers')
                                    <form action="{{ URL('student/delete', $student->id) }}" method="post"
                                        class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to delete this student')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-[#f44336] hover:bg-[#da190b] text-white font-semibold py-1 px-2 rounded text-sm">
                                            Delete
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="text-center mt-5">
            {{ $students->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </section>
@endsection


@section('scripts')
    <script></script>
@endsection
