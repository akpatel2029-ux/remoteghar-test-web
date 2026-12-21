<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Test Web (RemoteGhar AI)</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-50 via-white to-emerald-100/60 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl border border-emerald-200 shadow-lg p-7 sm:p-8">
        <div class="flex items-center gap-3 mb-6">
            <img src="{{ route('media.show', ['filename' => 'l.jfif']) }}" alt="Logo" class="w-12 h-12 rounded-xl object-cover border border-emerald-200">
            <div>
                <h1 class="text-xl font-extrabold text-emerald-950">Admin Control Panel</h1>
                <p class="text-xs text-slate-500">Test Web • RemoteGhar AI Testing</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-900 text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Admin Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="admin@gmail.com"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-emerald-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-emerald-200 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-sm transition">
                Sign In to Admin Panel
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-emerald-100 flex items-center justify-between text-xs text-slate-500">
            <a href="{{ route('home') }}" class="font-semibold text-emerald-700 hover:underline">← Back to Website</a>
            <span>Testing Website 2026</span>
        </div>
    </div>
</body>
</html>
