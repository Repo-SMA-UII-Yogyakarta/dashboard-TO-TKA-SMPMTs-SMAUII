<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - TO TKA SMA UII</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4 font-sans">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border-t-4 border-uii-blue p-8">
        <div class="text-center mb-6">
            <div class="w-12 h-12 bg-uii-blue text-white rounded-xl mx-auto flex items-center justify-center font-black text-xl mb-3 shadow">
                UII
            </div>
            <h2 class="text-2xl font-black text-gray-900">Login Administrator</h2>
            <p class="text-xs text-gray-500 mt-1">Sistem Informasi TO TKA SMP/MTs SMA UII</p>
        </div>

        @if(session('error'))
            <div class="mb-4 bg-red-50 text-red-700 text-xs p-3 rounded-lg border border-red-200">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="username" class="block text-xs font-bold text-gray-700 uppercase mb-1">Username Admin</label>
                <input type="text" name="username" id="username" value="{{ old('username') }}" required autofocus
                    placeholder="admin"
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-uii-blue focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-gray-700 uppercase mb-1">Password</label>
                <input type="password" name="password" id="password" required
                    placeholder="••••••••"
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-uii-blue focus:outline-none">
            </div>

            <div class="flex items-center justify-between text-xs text-gray-600">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="remember" class="rounded text-uii-blue">
                    Ingat sesi saya
                </label>
            </div>

            <button type="submit" class="w-full btn-primary py-2.5 text-sm font-bold shadow">
                Masuk ke Panel Admin
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('peserta.login') }}" class="text-xs text-uii-blue hover:underline">
                &larr; Kembali ke Portal Peserta
            </a>
        </div>
    </div>
</body>
</html>
