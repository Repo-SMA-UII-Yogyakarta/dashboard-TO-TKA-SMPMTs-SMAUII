<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TO TKA SMP/MTs - SMA UII')</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-uii-bg text-gray-800 min-h-screen flex flex-col font-sans">
    <!-- Header Resmi SMA UII -->
    <header class="bg-uii-blue text-white shadow-md border-b-4 border-uii-yellow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center font-black text-uii-blue text-xl shadow-sm border border-yellow-300">
                    UII
                </div>
                <div>
                    <h1 class="text-lg md:text-xl font-bold tracking-tight leading-tight">TO TKA SMP/MTs</h1>
                    <p class="text-xs text-yellow-300 font-medium tracking-wide">SMA UII YOGYAKARTA</p>
                </div>
            </div>

            @auth('peserta')
            <div class="flex items-center gap-4">
                <div class="hidden sm:block text-right">
                    <p class="text-sm font-semibold">{{ Auth::guard('peserta')->user()->nama }}</p>
                    <p class="text-xs text-blue-200">{{ Auth::guard('peserta')->user()->sekolah_asal }}</p>
                </div>
                <form action="{{ route('peserta.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs md:text-sm font-medium py-1.5 px-3 rounded-md transition shadow-sm inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Logout
                    </button>
                </form>
            </div>
            @endauth
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Flash Alert -->
        @if(session('error'))
            <div class="mb-5 bg-red-50 border-l-4 border-uii-danger p-4 rounded-r-lg shadow-sm flex items-start gap-3">
                <svg class="w-5 h-5 text-uii-danger shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                <div class="text-sm font-medium text-red-800">{{ session('error') }}</div>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-5 bg-green-50 border-l-4 border-uii-success p-4 rounded-r-lg shadow-sm flex items-start gap-3">
                <svg class="w-5 h-5 text-uii-success shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <div class="text-sm font-medium text-green-800">{{ session('success') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-4 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs text-gray-500">
            &copy; {{ date('Y') }} Panitia Try Out TKA SMP/MTs &bull; SMA UII Yogyakarta. All rights reserved.
        </div>
    </footer>
</body>
</html>
