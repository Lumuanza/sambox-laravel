@extends('layouts.app')
@section('title', 'Meus projetos')
@section('heading', 'Meus projetos')
@section('content')
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end"><div><h2 class="text-2xl font-bold">Todos os objetivos</h2><p class="mt-1 text-sm text-slate-500">Organiza e acompanha os teus planos de poupança.</p></div><a href="{{ route('projects.create') }}" class="btn-primary">+ Novo projeto</a></div>
<form method="GET" class="card mb-6 flex flex-col gap-3 p-4 sm:flex-row"><input class="field flex-1" name="search" value="{{ request('search') }}" placeholder="Pesquisar por nome ou categoria..."><button class="btn-secondary">Pesquisar</button>@if(request('search'))<a href="{{ route('projects.index') }}" class="btn-secondary">Limpar</a>@endif</form>
<div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
@forelse($projects as $project)
    <article class="card flex flex-col p-5 transition duration-200 hover:-translate-y-1 hover:shadow-md">
        <div class="flex items-start justify-between gap-3"><div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-xl text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">◎</div><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $project->balance >= $project->target_amount ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' }}">{{ $project->balance >= $project->target_amount ? 'Concluído' : 'Em andamento' }}</span></div>
        <h3 class="mt-4 text-lg font-bold">{{ $project->name }}</h3><p class="mt-1 text-sm text-slate-500">{{ $project->category ?: 'Objetivo pessoal' }}</p>
        <div class="mt-5 flex items-end justify-between gap-3"><div><p class="text-xs text-slate-500">Já poupado</p><p class="mt-1 text-xl font-bold">{{ number_format($project->balance, 0, ',', '.') }} <span class="text-xs font-medium text-slate-500">Kz</span></p></div><p class="text-right text-xs text-slate-500">Meta<br><strong class="text-sm text-slate-800 dark:text-slate-200">{{ number_format($project->target_amount, 0, ',', '.') }} Kz</strong></p></div>
        <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800"><div class="h-full rounded-full bg-emerald-500" style="width: {{ $project->progress }}%"></div></div><div class="mt-2 flex justify-between text-xs text-slate-500"><span>{{ number_format($project->progress, 1, ',', '.') }}%</span><span>Faltam {{ number_format($project->remaining, 0, ',', '.') }} Kz</span></div>
        <div class="mt-5 flex gap-2 border-t border-slate-100 pt-4 dark:border-slate-800"><a class="btn-primary flex-1" href="{{ route('projects.show', $project) }}">Abrir projeto</a><a class="btn-secondary" href="{{ route('projects.edit', $project) }}">Editar</a></div>
    </article>
@empty <div class="card col-span-full p-10 text-center"><p class="font-semibold">Nenhum projeto encontrado.</p><p class="mt-2 text-sm text-slate-500">Cria um objetivo ou altera a pesquisa.</p></div> @endforelse
</div>
<div class="mt-6">{{ $projects->links() }}</div>
@endsection
