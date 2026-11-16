@extends('layouts.app')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('content')
<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div><p class="text-sm text-slate-500">Olá, {{ auth()->user()->name }} 👋</p><h2 class="mt-1 text-2xl font-bold tracking-tight sm:text-3xl">Vamos alcançar os teus objetivos.</h2><p class="mt-2 text-sm text-slate-500">Cada contribuição aproxima-te do que queres conquistar.</p></div>
    <a href="{{ route('projects.create') }}" class="btn-primary">+ Criar projeto</a>
</div>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="card p-5"><div class="flex items-center justify-between"><p class="text-sm text-slate-500">Total poupado</p><span class="rounded-lg bg-emerald-50 px-2 py-1 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">↗</span></div><p class="mt-4 text-2xl font-bold">{{ number_format($totalSaved, 0, ',', '.') }} <span class="text-sm font-medium text-slate-500">Kz</span></p><p class="mt-2 text-xs text-slate-500">Saldo líquido dos projetos</p></div>
    <div class="card p-5"><div class="flex items-center justify-between"><p class="text-sm text-slate-500">Metas ativas</p><span class="rounded-lg bg-blue-50 px-2 py-1 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">◎</span></div><p class="mt-4 text-2xl font-bold">{{ $activeCount }}</p><p class="mt-2 text-xs text-slate-500">Projetos em andamento</p></div>
    <div class="card p-5"><div class="flex items-center justify-between"><p class="text-sm text-slate-500">Concluídos</p><span class="rounded-lg bg-amber-50 px-2 py-1 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">★</span></div><p class="mt-4 text-2xl font-bold">{{ $completedCount }}</p><p class="mt-2 text-xs text-slate-500">Objetivos alcançados</p></div>
    <div class="card p-5"><div class="flex items-center justify-between"><p class="text-sm text-slate-500">Metas totais</p><span class="rounded-lg bg-violet-50 px-2 py-1 text-violet-700 dark:bg-violet-500/10 dark:text-violet-400">⌁</span></div><p class="mt-4 text-2xl font-bold">{{ number_format($totalTargets, 0, ',', '.') }} <span class="text-sm font-medium text-slate-500">Kz</span></p><p class="mt-2 text-xs text-slate-500">Soma dos valores definidos</p></div>
</div>

<div class="mt-8 grid gap-6 xl:grid-cols-3">
    <section class="card p-5 sm:p-6 xl:col-span-2">
        <div class="mb-5 flex items-center justify-between"><div><h3 class="font-bold">Os teus projetos</h3><p class="mt-1 text-sm text-slate-500">Acompanha cada objetivo de perto.</p></div><a href="{{ route('projects.index') }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700">Ver todos →</a></div>
        @forelse($projects->take(5) as $project)
            <a href="{{ route('projects.show', $project) }}" class="block rounded-xl p-3 transition hover:bg-slate-50 sm:p-4 dark:hover:bg-slate-800/60">
                <div class="flex items-start justify-between gap-4"><div class="flex min-w-0 items-start gap-3"><div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-lg dark:bg-emerald-500/10">◎</div><div class="min-w-0"><p class="truncate font-semibold">{{ $project->name }}</p><p class="mt-1 text-xs text-slate-500">{{ $project->category ?: 'Objetivo pessoal' }}</p></div></div><div class="text-right"><p class="text-sm font-bold">{{ number_format($project->balance, 0, ',', '.') }} Kz</p><p class="mt-1 text-xs text-slate-500">de {{ number_format($project->target_amount, 0, ',', '.') }} Kz</p></div></div>
                <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800"><div class="h-full rounded-full bg-emerald-500 transition-all" style="width: {{ $project->progress }}%"></div></div>
                <div class="mt-2 flex justify-between text-xs text-slate-500"><span>{{ number_format($project->progress, 1, ',', '.') }}% concluído</span><span>Faltam {{ number_format($project->remaining, 0, ',', '.') }} Kz</span></div>
            </a>
        @empty
            <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center dark:border-slate-700"><p class="font-semibold">Ainda não tens projetos</p><p class="mt-2 text-sm text-slate-500">Cria a tua primeira meta de poupança.</p><a href="{{ route('projects.create') }}" class="btn-primary mt-4">Criar primeiro projeto</a></div>
        @endforelse
    </section>
    <section class="card p-5 sm:p-6"><h3 class="font-bold">Movimentos recentes</h3><p class="mt-1 text-sm text-slate-500">Últimas atividades registadas.</p>
        <div class="mt-5 space-y-4">
            @forelse($recentTransactions as $transaction)
                <div class="flex items-center gap-3"><div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $transaction->type === 'deposit' ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10' : 'bg-rose-50 text-rose-600 dark:bg-rose-500/10' }}">{{ $transaction->type === 'deposit' ? '↓' : '↑' }}</div><div class="min-w-0 flex-1"><p class="truncate text-sm font-semibold">{{ $transaction->project->name }}</p><p class="text-xs text-slate-500">{{ $transaction->occurred_at->format('d/m/Y') }} · {{ $transaction->type === 'deposit' ? 'Depósito' : 'Levantamento' }}</p></div><p class="whitespace-nowrap text-sm font-bold {{ $transaction->type === 'deposit' ? 'text-emerald-600' : 'text-rose-600' }}">{{ $transaction->type === 'deposit' ? '+' : '−' }}{{ number_format($transaction->amount, 0, ',', '.') }}</p></div>
            @empty <p class="py-8 text-center text-sm text-slate-500">Os teus movimentos aparecerão aqui.</p> @endforelse
        </div>
        <a href="{{ route('transactions.index') }}" class="mt-5 block text-center text-sm font-semibold text-emerald-600">Ver histórico completo →</a>
    </section>

</div>

<div>
    @include('dashboard._charts')
</div>

@endsection
