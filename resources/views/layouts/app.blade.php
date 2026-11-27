<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Finanzas API')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Ajustes visuales para DataTables en modo oscuro */
        .dataTables_wrapper { color: #cbd5e1; margin-top: 1rem; }
        .dataTables_wrapper input, .dataTables_wrapper select {
            background-color: #1e293b; color: #f8fafc; border: 1px solid #475569;
            border-radius: 0.375rem; padding: 0.25rem 0.5rem;
        }
        table.dataTable tbody tr { background-color: #0f172a !important; }
        table.dataTable tbody tr:hover { background-color: #1e293b !important; }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col">

    <!-- Barra de Navegación Global -->
    <nav class="bg-slate-950 border-b border-slate-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center space-x-2 text-indigo-400 font-bold text-lg">
                    <span>Finanzas API</span>
                </a>
                <div class="flex flex-wrap gap-2 text-xs sm:text-sm">
                    <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-md hover:bg-slate-800 {{ request()->routeIs('home') ? 'bg-indigo-600 text-white' : 'text-slate-300' }}">Inicio</a>
                    <a href="{{ route('roles.index') }}" class="px-3 py-1.5 rounded-md hover:bg-slate-800 {{ request()->routeIs('roles.*') ? 'bg-indigo-600 text-white' : 'text-slate-300' }}">Roles</a>
                    <a href="{{ route('usuarios.index') }}" class="px-3 py-1.5 rounded-md hover:bg-slate-800 {{ request()->routeIs('usuarios.*') ? 'bg-indigo-600 text-white' : 'text-slate-300' }}">Usuarios</a>
                    <a href="{{ route('cuentas.index') }}" class="px-3 py-1.5 rounded-md hover:bg-slate-800 {{ request()->routeIs('cuentas.*') ? 'bg-indigo-600 text-white' : 'text-slate-300' }}">Cuentas</a>
                    <a href="{{ route('categorias.index') }}" class="px-3 py-1.5 rounded-md hover:bg-slate-800 {{ request()->routeIs('categorias.*') ? 'bg-indigo-600 text-white' : 'text-slate-300' }}">Categorías</a>
                    <a href="{{ route('presupuestos.index') }}" class="px-3 py-1.5 rounded-md hover:bg-slate-800 {{ request()->routeIs('presupuestos.*') ? 'bg-indigo-600 text-white' : 'text-slate-300' }}">Presupuestos</a>
                    <a href="{{ route('presupuesto-items.index') }}" class="px-3 py-1.5 rounded-md hover:bg-slate-800 {{ request()->routeIs('presupuesto-items.*') ? 'bg-indigo-600 text-white' : 'text-slate-300' }}">Ítems</a>
                    <a href="{{ route('movimientos.index') }}" class="px-3 py-1.5 rounded-md hover:bg-slate-800 {{ request()->routeIs('movimientos.*') ? 'bg-indigo-600 text-white' : 'text-slate-300' }}">Movimientos</a>
                    <a href="{{ route('reportes.index') }}" class="px-3 py-1.5 rounded-md hover:bg-slate-800 {{ request()->routeIs('reportes.*') ? 'bg-indigo-600 text-white' : 'text-slate-300' }}">Reportes</a>
                    <a href="{{ route('auditorias.index') }}" class="px-3 py-1.5 rounded-md hover:bg-slate-800 {{ request()->routeIs('auditorias.*') ? 'bg-indigo-600 text-white' : 'text-slate-300' }}">Auditorías</a>
                    <a href="{{ route('historials.index') }}" class="px-3 py-1.5 rounded-md hover:bg-slate-800 {{ request()->routeIs('historials.*') ? 'bg-indigo-600 text-white' : 'text-slate-300' }}">Historial</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="mb-6 p-4 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-300">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 rounded-lg bg-rose-500/10 border border-rose-500/30 text-rose-300">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-800 text-center py-4 text-slate-500 text-xs">
        Desarrollado por Alonso Vasquez — Sistema de Gestión Financiera
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    @stack('scripts')
</body>
</html>