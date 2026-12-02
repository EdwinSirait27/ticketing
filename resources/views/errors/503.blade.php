<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <title>503 - Service Unavailable</title>
    <link rel="icon" type="image/png" href="https://cloud.mjm-bali.co.id/index.php/s/CHRczpYqozMHjoD/download">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@600;700&family=Instrument+Sans:wght@400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    {{-- Tailwind --}}
    <script>
        (function() { try { if (localStorage.getItem('tix-theme') === 'light') { document.documentElement.setAttribute('data-theme', 'light'); document.documentElement.style.colorScheme = 'light'; } } catch (e) {} })();
    </script>
    @vite('resources/css/app.css')

    {{-- PWA --}}
    <meta name="theme-color" content="#121916">
</head>

<body class="bg-slate-950 text-slate-100 antialiased">
    <div class="min-h-screen flex flex-col">

        <header class="px-6 py-4 border-b border-slate-800">
            <div class="flex items-center gap-3 max-w-5xl mx-auto">
                <img src="https://cloud.mjm-bali.co.id/index.php/s/fMMRXmq5cdkApNc/download" class="w-9 h-9 select-none pointer-events-none" draggable="false" alt="icon">
                <div>
                    <h2 class="font-display text-sm font-bold text-white">IT Departments</h2>
                    <p class="text-xs text-slate-400">Ticketing</p>
                </div>
            </div>
        </header>

        <main class="flex-1 px-6 py-16 lg:py-24">
            <div class="max-w-5xl mx-auto grid gap-12 lg:grid-cols-[minmax(0,1fr)_minmax(0,22rem)] lg:items-start">
                <div>
                    <p class="text-sm text-slate-400">Error 503</p>
                    <h1 class="font-display mt-3 text-4xl lg:text-6xl font-bold text-white leading-none">Service Unavailable</h1>
                    <p class="mt-5 text-slate-300 text-base leading-relaxed max-w-md">
                        Pembuat sedang lembur memperbaiki sistem :(
                    </p>
                    <p class="mt-2 text-slate-400 text-sm leading-relaxed max-w-md">
                        Sistem akan kembali normal secepatnya. Terima kasih atas kesabarannya.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <button onclick="location.reload()" class="inline-flex items-center h-11 px-5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl transition-colors">
                            Coba Lagi
                        </button>
                        <button onclick="history.back()" class="inline-flex items-center h-11 px-5 border border-slate-700 hover:bg-slate-800 text-slate-200 font-medium rounded-xl transition-colors">
                            Previous Page
                        </button>
                    </div>
                </div>

                <div class="text-sm text-slate-400">
                    <h3 class="font-medium text-slate-200 pb-2.5">Suggest for you</h3>
                    <ul>
                        <li class="py-2.5 border-t border-slate-800">Tunggu beberapa menit lalu muat ulang halaman</li>
                        <li class="py-2.5 border-t border-slate-800">Simpan pekerjaan Anda di tempat lain sementara</li>
                        <li class="py-2.5 border-t border-slate-800">Hubungi tim IT jika masalah berlanjut</li>
                    </ul>
                    <div class="mt-8 pt-4 border-t border-slate-800">
                        <p class="text-xs text-slate-500 mb-1">Need Help?</p>
                        <a href="#" class="text-sm text-blue-400 hover:text-blue-300 underline-offset-4 hover:underline font-medium">Contact IT Departments</a>
                    </div>
                </div>
            </div>
        </main>

        <footer class="px-6 py-4 border-t border-slate-800">
            <p class="text-xs text-slate-500 max-w-5xl mx-auto"> &copy; 2025 SerTix, Developed by Edwin Sirait</p>
        </footer>

    </div>
</body>
</html>
