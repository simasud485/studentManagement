<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Management')</title>

    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Page-specific styles --}}
    @yield('styles')
</head>

<body class="bg-gray-100 min-h-screen flex flex-col m-0 p-0">

    @include('layouts.partials.navbar')

    <div class="flex flex-1">
        @include('layouts.partials.sidebar')

        <main class="flex-1 p-6">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                    role="alert">
                    <strong class="font-bold">Success!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Whoops!</strong>
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{-- The page content goes HERE --}}
            @yield('content')
        </main>
    </div>
    @include('layouts.partials.footer')

    @yield('scripts')
</body>


</html>
