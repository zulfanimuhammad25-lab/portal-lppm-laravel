<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin LPPM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 px-4">
    <form method="POST" action="{{ route('login.attempt') }}" class="w-full max-w-sm rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        <h1 class="mb-4 text-xl font-bold text-slate-900">Login Admin LPPM</h1>
        <x-alert />
        <label class="mb-1 block text-sm font-medium" for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mb-3 w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        <label class="mb-1 block text-sm font-medium" for="password">Password</label>
        <input id="password" name="password" type="password" required class="mb-3 w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
        <label class="mb-4 flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300"> Ingat saya</label>
        <button type="submit" class="w-full rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800">Masuk</button>
    </form>
</body>
</html>
