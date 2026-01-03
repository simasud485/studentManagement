@extends('layouts.app')

@section('title', 'Students')

@section('styles')
    <style>

    </style>
@endsection

@section('scripts')
    <script>
        // alert('hi');
    </script>
@endsection

@section('content')

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">All Students</h1>

        <a href="#" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">
            Add Student
        </a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">

        <table class="min-w-full text-left">
            <thead>
                <tr class="border-b">
                    <th class="py-2">ID</th>
                    <th class="py-2">Name</th>
                    <th class="py-2">Class</th>
                    <th class="py-2 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                {{-- @forelse($students as $student) --}}
                <tr class="border-b">
                    <td class="py-2">{{ $id }}</td>
                    <td class="py-2">{{ $name }}</td>
                    <td class="py-2">One</td>
                    <td class="py-2 text-right">
                        <a href="#" class="bg-blue-500 text-white px-3 py-1 rounded">Edit</a>
                        <button class="bg-red-500 text-white px-3 py-1 rounded">Delete</button>
                    </td>
                </tr>
                {{-- @empty --}}
                <tr>
                    <td colspan="4" class="py-4 text-center text-gray-500">No students available.</td>
                </tr>
                {{-- @endforelse --}}
            </tbody>
        </table>

    </div>

@endsection
