<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin sign in — Food King</title>
    <link rel="icon" type="image/png" href="{{ asset('images/fk-emblem-transparent.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body flex min-h-screen items-center justify-center px-5 py-12 font-body text-charcoal antialiased">
    <div class="w-full max-w-md rounded-lg border border-line bg-paper p-8 shadow-sm">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/fk-emblem-transparent.png') }}" alt="Food King" class="h-11 w-11 object-contain">
            <div>
                <p class="font-display text-lg font-semibold tracking-[0.18em]">FOOD KING</p>
                <p class="text-[0.65rem] uppercase tracking-[0.22em] text-charcoal-soft/60">Admin panel</p>
            </div>
        </div>

        <h1 class="mt-8 font-display text-3xl font-semibold">Sign in</h1>
        <p class="mt-2 text-sm text-charcoal-soft">Use the account provided by your super admin.</p>

        @if(session('status'))
            <div class="mt-5 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="mt-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}" class="mt-6 grid gap-4">
            @csrf
            <x-admin.field name="email" label="Email" type="email" required autocomplete="email" />
            <label class="block">
                <span class="mb-2 block text-xs font-medium uppercase tracking-[0.14em] text-charcoal-soft">Password</span>
                <input type="password" name="password" required autocomplete="current-password" class="w-full rounded-md border border-line bg-white px-3 py-2.5 text-sm outline-none focus:border-gold">
            </label>
            <label class="flex items-center gap-2 text-sm text-charcoal-soft">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-line text-gold focus:ring-gold"> Remember me
            </label>
            <button type="submit" class="rounded-full bg-gold px-6 py-3 text-sm font-semibold uppercase tracking-[0.14em] text-ink">Sign in</button>
        </form>

        <p class="mt-6 text-xs leading-relaxed text-charcoal-soft/70">Forgot your password? Email is not used for this site; ask a super admin to reset it, or run <code class="rounded bg-paper-soft px-1 py-0.5">php artisan admin:password you@example.com</code> on the server.</p>
    </div>
</body>
</html>
