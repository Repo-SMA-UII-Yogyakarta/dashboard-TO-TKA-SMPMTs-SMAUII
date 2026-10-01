<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - TO TKA SMA UII')</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col font-sans">
    <!-- Navbar Admin -->
    <nav class="bg-uii-blue text-white shadow-md border-b-4 border-uii-yellow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-6">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('images/logo-sma-uii.png') }}" alt="Logo SMA UII" class="w-9 h-9 object-contain drop-shadow-sm">
                        <div>
                            <span class="font-extrabold text-base tracking-tight block">PANEL ADMIN</span>
                            <span class="text-[10px] text-yellow-300 font-semibold tracking-wider block">TO TKA SMA UII</span>
                        </div>
                    </a>

                    <!-- Nav Links -->
                    <div class="hidden md:flex items-center space-x-1 pl-4 border-l border-blue-800">
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-md text-xs font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-blue-800 text-yellow-300' : 'text-blue-100 hover:bg-blue-800/60' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.jadwal.index') }}" class="px-3 py-2 rounded-md text-xs font-semibold {{ request()->routeIs('admin.jadwal.*') ? 'bg-blue-800 text-yellow-300' : 'text-blue-100 hover:bg-blue-800/60' }}">
                            Jadwal TO
                        </a>
                        <a href="{{ route('admin.peserta.index') }}" class="px-3 py-2 rounded-md text-xs font-semibold {{ request()->routeIs('admin.peserta.*') ? 'bg-blue-800 text-yellow-300' : 'text-blue-100 hover:bg-blue-800/60' }}">
                            Data Peserta
                        </a>
                        <a href="{{ route('admin.nilai.index') }}" class="px-3 py-2 rounded-md text-xs font-semibold {{ request()->routeIs('admin.nilai.*') ? 'bg-blue-800 text-yellow-300' : 'text-blue-100 hover:bg-blue-800/60' }}">
                            Nilai Ujian
                        </a>
                        <a href="{{ route('admin.pembahasan.index') }}" class="px-3 py-2 rounded-md text-xs font-semibold {{ request()->routeIs('admin.pembahasan.*') ? 'bg-blue-800 text-yellow-300' : 'text-blue-100 hover:bg-blue-800/60' }}">
                            File Pembahasan
                        </a>
                        <a href="{{ route('admin.settings.index') }}" class="px-3 py-2 rounded-md text-xs font-semibold {{ request()->routeIs('admin.settings.*') ? 'bg-blue-800 text-yellow-300' : 'text-blue-100 hover:bg-blue-800/60' }}">
                            Pengaturan
                        </a>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-xs text-blue-200 hidden sm:inline">Petugas: <strong class="text-white">{{ Auth::guard('admin')->user()->name }}</strong></span>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-medium py-1.5 px-3 rounded-md transition shadow-sm inline-flex items-center gap-1">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Flash Alerts -->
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

        @if(session('import_errors') && count(session('import_errors')) > 0)
            <div class="mb-5 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg shadow-sm">
                <h4 class="text-xs font-bold text-yellow-800 uppercase tracking-wide mb-1">Catatan Baris Impor:</h4>
                <ul class="list-disc list-inside text-xs text-yellow-700 space-y-0.5 max-h-36 overflow-y-auto">
                    @foreach(session('import_errors') as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-200 py-3 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs text-gray-500">
            Panel Administrator TO TKA SMP/MTs &bull; SMA UII Yogyakarta
        </div>
    </footer>
</body>
</html>
