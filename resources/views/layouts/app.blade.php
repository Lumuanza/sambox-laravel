<!DOCTYPE html>
<html lang="pt" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Meu Cofre</title>
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/Chart.min.js') }}"></script>
    <script src="{{ asset('assets/js/fontawesome.js') }}"></script>
    <script>
        (() => {
            try {
                const saved = localStorage.getItem('meu-cofre-theme');
                const prefersDark = window.matchMedia &&
                    window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.classList.toggle(
                    'dark',
                    saved ? saved === 'dark' : prefersDark
                );
            } catch (error) {
                // A aplicação continua a funcionar mesmo se o armazenamento estiver bloqueado.
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full">
<div class="min-h-screen">
    <div data-sidebar-overlay class="fixed inset-0 z-30 hidden bg-slate-950/50 md:hidden" aria-hidden="true"></div>
    <aside id="app-sidebar" data-sidebar class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-300 ease-in-out dark:border-slate-800 dark:bg-slate-900 md:translate-x-0" aria-label="Menu principal">
        <div class="flex h-20 items-center gap-3 border-b border-slate-200 px-6 dark:border-slate-800">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-lg font-black text-white">M</div>
            <div><p class="font-bold tracking-tight">Meu Cofre</p><p class="text-xs text-slate-500">Poupança com propósito</p></div>
        </div>
        <nav class="flex-1 space-y-1 px-4 py-6">
            @php $nav = [
                ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'fa-gauge-high'],
                ['route' => 'projects.index', 'label' => 'Meus projetos', 'icon' => 'fa-bullseye'],
                ['route' => 'transactions.index', 'label' => 'Histórico', 'icon' => 'fa-clock-rotate-left'],
            ]; @endphp
            @foreach($nav as $item)
                <a href="{{ route($item['route']) }}" class="group flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs($item['route']) || ($item['route'] === 'projects.index' && request()->routeIs('projects.*')) ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' }}">
                    <i class="fa-solid {{ $item['icon'] }} w-5 text-center" aria-hidden="true"></i><span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
        <div class="m-4 rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/70">
            <p class="text-sm font-semibold">Cada kwanza conta.</p>
            <p class="mt-1 text-xs leading-5 text-slate-500 dark:text-slate-400">Pequenos passos, grandes objetivos.</p>
        </div>
        <div class="border-t border-slate-200 p-4 dark:border-slate-800">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 font-bold text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="min-w-0 flex-1"><p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p><p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p></div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-xs text-slate-500 hover:text-red-500" title="Terminar sessão">Sair</button></form>
            </div>
        </div>
    </aside>

    <main class="min-h-screen md:pl-72">
        <header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-8 dark:border-slate-800 dark:bg-slate-950/90">
            <div class="flex items-center gap-3">
                <button data-mobile-menu type="button" class="rounded-lg p-2 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 md:hidden dark:hover:bg-slate-800" aria-label="Abrir menu" aria-controls="app-sidebar" aria-expanded="false"><i class="fa-solid fa-bars text-lg" aria-hidden="true"></i></button>
                <div><p class="text-xs text-slate-500">O teu progresso financeiro</p><h1 class="text-lg font-bold">@yield('heading', 'Dashboard')</h1></div>
            </div>
            <div class="flex items-center gap-3">
                <button data-theme-toggle type="button" class="rounded-xl border border-slate-200 px-3 py-2 text-sm transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:border-slate-700 dark:hover:bg-slate-800" aria-label="Mudar para tema escuro" title="Alternar tema"><span class="dark:hidden"><i class="fa-solid fa-moon mr-1" aria-hidden="true"></i> Tema escuro</span><span class="hidden dark:inline"><i class="fa-solid fa-sun mr-1" aria-hidden="true"></i> Tema claro</span></button>
                <a href="{{ route('projects.create') }}" class="hidden sm:inline-flex btn-primary">+ Novo projeto</a>
            </div>
        </header>
        <div class="mx-auto max-w-7xl p-4 sm:p-8">
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/50 dark:text-emerald-300">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/50 dark:text-red-300">
                    <p class="mb-1 font-semibold">Verifica os dados:</p><ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
            <footer class="mt-12 border-t border-slate-200 pt-5 text-xs text-slate-500 dark:border-slate-800">Meu Cofre · Registo pessoal de objetivos financeiros · Valores em Kz</footer>
        </div>
    </main>
</div>
</body>
</html>
