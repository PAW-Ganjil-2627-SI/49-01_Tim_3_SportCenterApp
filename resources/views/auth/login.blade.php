<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Lapangan & Area</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-100 p-4 font-sans text-gray-900">
    <main class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">
        <p class="text-xs font-semibold tracking-wider text-indigo-600 uppercase">SISTEM LAPANGAN &amp; AREA</p>
        <h1 class="mt-1 text-2xl font-bold text-gray-900">Masuk ke akun</h1>
        <p class="mt-1 mb-6 text-sm text-gray-500">Gunakan email dan password akun Anda.</p>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                @error('email')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                @error('password')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <label for="remember" class="flex items-center gap-2 text-sm text-gray-600">
                <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember'))
                    class="size-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                Ingat saya
            </label>

            <button type="submit" class="w-full rounded-xl bg-indigo-600 py-2.5 font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                Masuk
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Daftar</a>
        </p>
    </main>
</body>
</html>
