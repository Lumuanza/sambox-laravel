@extends('layouts.app')
@section('title', 'Histórico')
@section('heading', 'Histórico')
@section('content')
<div class="mb-6"><h2 class="text-2xl font-bold">Todos os movimentos</h2><p class="mt-1 text-sm text-slate-500">Consulta depósitos e levantamentos dos teus projetos.</p></div>
<form method="GET" class="card mb-6 grid gap-3 p-4 sm:grid-cols-4">
<div><label class="label" for="type">Tipo</label><select class="field" id="type" name="type"><option value="">Todos</option><option value="deposit" @selected(request('type')==='deposit')>Depósitos</option><option value="withdrawal" @selected(request('type')==='withdrawal')>Levantamentos</option></select></div>
<div><label class="label" for="from">De</label><input class="field" type="date" id="from" name="from" value="{{ request('from') }}"></div>
<div><label class="label" for="to">Até</label><input class="field" type="date" id="to" name="to" value="{{ request('to') }}"></div>
<div class="flex items-end gap-2"><button class="btn-primary flex-1">Filtrar</button><a href="{{ route('transactions.index') }}" class="btn-secondary">Limpar</a></div>
</form>
<div class="card overflow-hidden"><div class="overflow-x-auto"><table class="w-full min-w-[650px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800/70"><tr><th class="px-5 py-4">Data</th><th class="px-5 py-4">Projeto</th><th class="px-5 py-4">Tipo</th><th class="px-5 py-4">Observação</th><th class="px-5 py-4 text-right">Valor</th></tr></thead><tbody class="divide-y divide-slate-100 dark:divide-slate-800">
@forelse($transactions as $transaction)<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40"><td class="px-5 py-4 whitespace-nowrap">{{ $transaction->occurred_at->format('d/m/Y H:i') }}</td><td class="px-5 py-4"><a href="{{ route('projects.show', $transaction->project) }}" class="font-semibold hover:text-emerald-600">{{ $transaction->project->name }}</a></td><td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $transaction->type === 'deposit' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-400' }}">{{ $transaction->type === 'deposit' ? 'Depósito' : 'Levantamento' }}</span></td><td class="px-5 py-4 text-slate-500">{{ $transaction->note ?: '—' }}</td><td class="px-5 py-4 text-right whitespace-nowrap font-bold {{ $transaction->type === 'deposit' ? 'text-emerald-600' : 'text-rose-600' }}">{{ $transaction->type === 'deposit' ? '+' : '−' }}{{ number_format($transaction->amount, 0, ',', '.') }} Kz</td></tr>
@empty<tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">Nenhum movimento encontrado para estes filtros.</td></tr>@endforelse
</tbody></table></div><div class="border-t border-slate-200 p-4 dark:border-slate-800">{{ $transactions->links() }}</div></div>
@endsection
