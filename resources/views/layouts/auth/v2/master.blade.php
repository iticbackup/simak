<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Inter & JetBrains Mono (untuk jam digital) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    <!-- Konfigurasi Kustom Tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    animation: {
                        'pulse-slow': 'pulse 6s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    }
                }
            }
        }
    </script>
    @yield('css')
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex items-center justify-center p-4 sm:p-6 relative overflow-x-hidden selection:bg-emerald-500/30 selection:text-emerald-200">

    <!-- Latar Belakang Dekoratif (Ambient Glow & Grid Pattern) -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <!-- Pola Grid Halus -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#1e293b_1px,transparent_1px),linear-gradient(to_bottom,#1e293b_1px,transparent_1px)] bg-[size:3rem_3rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_50%,#000_70%,transparent_100%)] opacity-25"></div>
        <!-- Cahaya Gradasi Emerald & Cyan -->
        <div class="absolute -top-24 -left-24 w-80 h-80 sm:w-[28rem] sm:h-[28rem] bg-emerald-600/20 rounded-full blur-3xl animate-pulse-slow"></div>
        <div class="absolute -bottom-24 -right-24 w-80 h-80 sm:w-[28rem] sm:h-[28rem] bg-cyan-600/20 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 3s;"></div>
    </div>

    <!-- Kontainer Utama -->
    <main class="w-full max-w-4xl relative z-10 grid grid-cols-1 lg:grid-cols-12 bg-slate-900/80 backdrop-blur-xl border border-slate-800/80 rounded-3xl shadow-2xl shadow-black/60 overflow-hidden">
        @yield('content')
    </main>

    <!-- Logika JavaScript Interaktif -->
    @yield('js')
</body>
</html>
