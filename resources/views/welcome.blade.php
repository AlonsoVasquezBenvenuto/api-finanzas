<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finanzas API — Sistema de Gestión</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#111528] text-slate-100 min-h-screen flex flex-col justify-between font-sans antialiased">

    <header class="max-w-6xl w-full mx-auto px-6 py-6 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-600/30">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <span class="font-bold text-lg tracking-tight text-white">Finanzas API</span>
        </div>

        <span class="px-3 py-1 text-xs font-medium rounded-full bg-indigo-950/80 text-indigo-300 border border-indigo-800/60">
            v2.0.0
        </span>

        <a href="{{ url('/roles') }}"
           class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm rounded-xl shadow-lg shadow-indigo-600/25 transition">
            Ingresar al Sistema CRUD →
        </a>
    </header>

    <main class="max-w-4xl mx-auto px-6 text-center my-auto py-12">
        <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-emerald-950/60 border border-emerald-700/50 text-emerald-400 text-xs font-medium mb-6">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span>Sistema Online y Conectado</span>
        </div>

        <h1 class="text-5xl sm:text-6xl font-extrabold tracking-tight leading-tight mb-5 bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
            Bienvenido a tu API de<br>Finanzas
        </h1>

        <p class="text-slate-400 text-lg max-w-xl mx-auto mb-12">
            Gestión inteligente de ingresos, egresos y control presupuestario
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-3xl mx-auto text-left">
            <a href="{{ url('/presupuestos') }}"
               class="p-5 rounded-xl bg-slate-800/40 hover:bg-slate-800/70 border border-slate-700/60 hover:border-indigo-500/50 transition">
                <span class="text-xs font-semibold tracking-wider text-slate-300 uppercase">Presupuestos</span>
            </a>

            <a href="{{ url('/cuentas') }}"
               class="p-5 rounded-xl bg-slate-800/40 hover:bg-slate-800/70 border border-slate-700/60 hover:border-indigo-500/50 transition">
                <span class="text-xs font-semibold tracking-wider text-slate-300 uppercase">Cuentas y Métodos de Pago</span>
            </a>

            <a href="{{ url('/movimientos') }}"
               class="p-5 rounded-xl bg-slate-800/40 hover:bg-slate-800/70 border border-slate-700/60 hover:border-indigo-500/50 transition">
                <span class="text-xs font-semibold tracking-wider text-slate-300 uppercase">Transacciones</span>
            </a>
        </div>
    </main>

    <footer class="py-6 text-center text-xs text-slate-600">
        Laravel REST API &amp; CRUD &bull; PostgreSQL
    </footer>

</body>
</html>