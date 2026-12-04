<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>IT Departments Ticketing</title>
    <link rel="icon" type="image/png" href="{{ Storage::disk('s3')->url('logos/asianbay_logomark.ico') }}">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@600;700&family=Instrument+Sans:wght@400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script>
        (function() { try { if (localStorage.getItem('tix-theme') === 'light') { document.documentElement.setAttribute('data-theme', 'light'); document.documentElement.style.colorScheme = 'light'; } } catch (e) {} })();
    </script>
    @vite('resources/css/app.css')
    <meta name="theme-color" content="#121916">
    <script src="//unpkg.com/alpinejs" defer></script>
</head>

<body class="bg-slate-950 text-slate-100 antialiased">
    <div class="min-h-screen grid lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">

        <aside class="flex flex-col justify-between gap-10 px-6 pt-6 pb-8 lg:px-12 lg:py-12 bg-slate-900 border-b lg:border-b-0 lg:border-r border-slate-800">
            <div class="flex items-center gap-3">
                <img src="{{ Storage::disk('s3')->url('logos/asianbay.png') }}"
                    class="w-12 h-12 select-none pointer-events-none" draggable="false" alt="icon">
                <div>
                    <h1 class="font-display text-lg font-bold text-white leading-tight">{{ __('auth.it') }}</h1>
                    <p class="text-sm text-slate-400">{{ __('auth.tiket') }}</p>
                </div>
            </div>

            <div class="hidden lg:block">
                <h3 class="font-display text-3xl font-bold text-white leading-tight max-w-sm">{{ __('auth.departemen') }}</h3>
                <p class="mt-4 text-sm text-slate-400 leading-relaxed max-w-sm">
                    {{ __('auth.departemennote') }}
                </p>
            </div>

            <p class="hidden lg:block text-xs text-slate-500">
                © {{ date('Y') }} SerTix. Developed by Edwin Sirait
            </p>
        </aside>

        <main class="flex flex-col px-6 py-8 lg:px-16 lg:py-12">
            <nav class="flex items-center justify-end gap-5 text-sm">
                <a href="{{ route('about') }}"
                    class="text-slate-400 hover:text-white transition-colors">
                    About
                </a>
                <a href="{{ route('lang.switch', 'id') }}"
                    class="text-slate-400 hover:text-white transition-colors">
                    Indonesia
                </a>
                <a href="{{ route('lang.switch', 'en') }}"
                    class="text-slate-400 hover:text-white transition-colors">
                    English
                </a>
                <button type="button" class="theme-switch" data-theme-switch aria-label="Switch to light mode" aria-pressed="false">
                                <svg aria-hidden="true" class="icon-moon w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z" /></svg>
                                <svg aria-hidden="true" class="icon-sun w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" /><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" /></svg>
                            </button>
            </nav>

            <div class="flex-1 flex items-center py-12">
            <div class="w-full max-w-sm lg:ml-[8%]">
                <div class="mb-8">
                    <h2 class="font-display text-3xl font-bold text-white mb-2">Verifikasi 2FA</h2>
                    <p class="text-sm text-slate-400">
                        Masukkan kode 6 digit dari aplikasi Authenticator yang terhubung dengan akun HRX Anda.
                    </p>
                </div>

                <form method="POST" action="{{ route('2fa.verify.post') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="code" class="block text-sm font-medium text-slate-300 mb-2">Kode Authenticator</label>
                        <input type="text" id="code" name="code" required autofocus autocomplete="one-time-code"
                            inputmode="numeric" maxlength="10"
                            class="w-full px-4 h-12 bg-slate-900 border border-slate-700 rounded-xl text-white text-center text-lg tracking-[0.4em] font-mono placeholder-slate-600 hover:border-slate-600 focus:outline-none focus:border-blue-400 transition-colors duration-150"
                            placeholder="000000">
                        @error('code')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-xs text-slate-500">
                            Tidak bisa membuka Authenticator? Masukkan salah satu <span class="text-slate-300">recovery code</span>
                            (10 karakter) dari HRX. Setiap recovery code hanya bisa dipakai sekali.
                        </p>
                    </div>

                    <button type="submit"
                        class="w-full h-12 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-medium rounded-xl transition-colors duration-150 flex items-center justify-center">
                        <span>Verifikasi</span>
                    </button>

                    <a href="{{ route('login') }}" class="block text-center text-sm text-slate-400 hover:text-white">
                        Kembali ke login
                    </a>
                </form>
            </div>
            </div>

            <footer class="lg:hidden pt-6 border-t border-slate-800 space-y-2">
                <p class="text-sm font-medium text-slate-200">{{ __('auth.departemen') }}</p>
                <p class="text-xs text-slate-400">{{ __('auth.departemennote') }}</p>
                <p class="text-xs text-slate-500">© {{ date('Y') }} SerTix. Developed by Edwin Sirait</p>
            </footer>
        </main>
    </div>
    <script>
        (function() {
            var root = document.documentElement;
            function sync() {
                var light = root.getAttribute('data-theme') === 'light';
                root.style.colorScheme = light ? 'light' : 'dark';
                document.querySelectorAll('[data-theme-switch]').forEach(function(b) {
                    var label = light ? 'Switch to dark mode' : 'Switch to light mode';
                    b.setAttribute('aria-pressed', light ? 'true' : 'false');
                    b.setAttribute('aria-label', label);
                    b.title = label;
                });
                var meta = document.querySelector('meta[name="theme-color"]');
                if (meta) meta.setAttribute('content', light ? '#f6f4ee' : '#121916');
            }
            document.addEventListener('click', function(e) {
                var b = e.target.closest('[data-theme-switch]');
                if (!b) return;
                var light = root.getAttribute('data-theme') !== 'light';
                if (light) root.setAttribute('data-theme', 'light'); else root.removeAttribute('data-theme');
                try { localStorage.setItem('tix-theme', light ? 'light' : 'dark'); } catch (err) {}
                sync();
            });
            sync();
        })();
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-top-right",
            timeOut: "3000"
        };
        @if (session('success'))
            toastr.success(@json(session('success')));
        @endif
        @if (session('error'))
            toastr.error(@json(session('error')));
        @endif
    </script>
</body>

</html>
