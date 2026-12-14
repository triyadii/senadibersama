<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Admin — Studio Undangan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Homemade+Apple&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="desk-backdrop flex min-h-dvh items-center justify-center p-4 text-[#3F232A] antialiased" style="font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;">
    <main class="storybook-paper w-full max-w-md rounded-3xl border border-crimson/15 p-6 shadow-2xl sm:p-8">
        <div class="text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-crimson/10 text-xl text-crimson">
                🔒
            </div>
            <h1 class="mt-3 font-script text-2xl text-crimson">Studio Admin</h1>
            <p class="mt-1 text-xs text-rose-ink">
                Masukkan kredensial atau token akses statis yang terdaftar di <code>.env</code> untuk mengelola undangan.
            </p>
        </div>

        @if (session('status'))
            <div class="mt-4 rounded-2xl border border-sage/40 bg-[#EDF3E6] px-4 py-2.5 text-xs font-medium text-[#3F572B]">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-2xl border border-crimson/30 bg-[#FDF0F3] px-4 py-2.5 text-xs font-medium text-crimson">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Mode Switcher: Username/Password vs Static Token --}}
        @php($activeMode = old('login_mode', $errors->has('access_token') ? 'token' : 'credentials'))
        <div class="mt-5 grid grid-cols-2 gap-1.5 rounded-2xl bg-crimson/8 p-1">
            <button
                type="button"
                data-auth-tab="credentials"
                class="cursor-pointer rounded-xl px-3 py-2 text-xs font-semibold transition {{ $activeMode === 'credentials' ? 'bg-white text-crimson shadow-xs' : 'text-rose-ink hover:text-crimson' }}"
            >
                Username &amp; Password
            </button>
            <button
                type="button"
                data-auth-tab="token"
                class="cursor-pointer rounded-xl px-3 py-2 text-xs font-semibold transition {{ $activeMode === 'token' ? 'bg-white text-crimson shadow-xs' : 'text-rose-ink hover:text-crimson' }}"
            >
                Token Statis
            </button>
        </div>

        {{-- Form 1: Username & Password --}}
        <form
            id="form-credentials"
            action="{{ route('admin.login.store') }}"
            method="POST"
            class="mt-5 space-y-4 {{ $activeMode === 'credentials' ? '' : 'hidden' }}"
        >
            @csrf
            <input type="hidden" name="login_mode" value="credentials">

            <div>
                <label for="username" class="block text-xs font-semibold text-[#5C343E]">Username</label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    required
                    autocomplete="username"
                    value="{{ old('username') }}"
                    placeholder="admin"
                    class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-[#5C343E]">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••••••"
                    class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="w-full cursor-pointer rounded-full bg-crimson py-2.5 text-sm font-semibold text-paper shadow-sm transition hover:bg-crimson-soft"
            >
                Masuk ke Panel Admin
            </button>
        </form>

        {{-- Form 2: Static Access Token --}}
        <form
            id="form-token"
            action="{{ route('admin.login.store') }}"
            method="POST"
            class="mt-5 space-y-4 {{ $activeMode === 'token' ? '' : 'hidden' }}"
        >
            @csrf
            <input type="hidden" name="login_mode" value="token">

            <div>
                <label for="access_token" class="block text-xs font-semibold text-[#5C343E]">Token Akses Statis</label>
                <input
                    id="access_token"
                    name="access_token"
                    type="password"
                    required
                    autocomplete="off"
                    placeholder="Tempel ADMIN_ACCESS_TOKEN di sini..."
                    class="mt-1 w-full rounded-xl border border-crimson/20 bg-white px-3.5 py-2.5 text-sm focus:border-crimson focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="w-full cursor-pointer rounded-full bg-crimson py-2.5 text-sm font-semibold text-paper shadow-sm transition hover:bg-crimson-soft"
            >
                Verifikasi Token &amp; Masuk
            </button>
        </form>

        <div class="mt-6 border-t border-crimson/10 pt-4 text-center">
            <a href="{{ route('invitation.show') }}" class="text-xs font-medium text-rose-ink hover:text-crimson hover:underline">
                ← Kembali ke Halaman Undangan
            </a>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabs = document.querySelectorAll('[data-auth-tab]');
            const formCreds = document.getElementById('form-credentials');
            const formToken = document.getElementById('form-token');

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const mode = tab.dataset.authTab;
                    tabs.forEach((btn) => {
                        const active = btn.dataset.authTab === mode;
                        btn.className = active
                            ? 'cursor-pointer rounded-xl px-3 py-2 text-xs font-semibold transition bg-white text-crimson shadow-xs'
                            : 'cursor-pointer rounded-xl px-3 py-2 text-xs font-semibold transition text-rose-ink hover:text-crimson';
                    });
                    formCreds?.classList.toggle('hidden', mode !== 'credentials');
                    formToken?.classList.toggle('hidden', mode !== 'token');
                });
            });
        });
    </script>
</body>
</html>

