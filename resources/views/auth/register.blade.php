<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem Lapangan & Area</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-100 p-4 font-sans text-gray-900">
    <main class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">
        <p class="text-xs font-semibold tracking-wider text-indigo-600 uppercase">SISTEM LAPANGAN &amp; AREA</p>
        <h1 class="mt-1 text-2xl font-bold text-gray-900">Buat akun</h1>
        <p class="mt-1 mb-6 text-sm text-gray-500">Daftarkan akun untuk mengelola data lapangan.</p>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Nama lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                @error('name')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                @error('email')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">Password</label>
                <input id="password" type="password" name="password" autocomplete="new-password" required
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                @error('password')
                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700">Konfirmasi password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-gray-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
            </div>

            <button type="submit" class="w-full rounded-xl bg-indigo-600 py-2.5 font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                Daftar
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Masuk</a>
        </p>
    </main>
</body>
</html>
