@extends('layouts.app')
@section('title', $project->name)
@section('heading', $project->name)
@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div><a href="{{ route('projects.index') }}" class="text-sm font-semibold text-emerald-600">← Meus projetos</a>
            <h2 class="mt-3 text-2xl font-bold sm:text-3xl">{{ $project->name }}</h2>
            <p class="mt-2 text-sm text-slate-500">{{ $project->category ?: 'Objetivo pessoal' }} @if ($project->target_date)
                    · Meta para {{ $project->target_date->format('d/m/Y') }}
                @endif
            </p>
        </div><a href="{{ route('projects.edit', $project) }}" class="btn-secondary">Editar projeto</a>
    </div>
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="card p-5">
            <p class="text-sm text-slate-500">Saldo atual</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">{{ number_format($project->balance, 0, ',', '.') }} Kz</p>
        </div>
        <div class="card p-5">
            <p class="text-sm text-slate-500">Meta</p>
            <p class="mt-2 text-2xl font-bold">{{ number_format($project->target_amount, 0, ',', '.') }} Kz</p>
        </div>
        <div class="card p-5">
            <p class="text-sm text-slate-500">Falta atingir</p>
            <p class="mt-2 text-2xl font-bold">{{ number_format($project->remaining, 0, ',', '.') }} Kz</p>
        </div>
    </div>
    <div class="mt-6 grid gap-6 xl:grid-cols-5">
        <section class="card p-5 sm:p-6 xl:col-span-3">
            <div class="flex items-center justify-between">
                <h3 class="font-bold">Histórico do projeto</h3><span
                    class="text-sm font-semibold text-emerald-600">{{ number_format($project->progress, 1, ',', '.') }}%</span>
            </div>
            <div class="mt-4 h-3 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                <div class="h-full rounded-full bg-emerald-500 transition-all" style="width: {{ $project->progress }}%">
                </div>
            </div>
            <div class="mt-6 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-slate-500">
                        <tr>
                            <th class="pb-3 pr-3">Data</th>
                            <th class="pb-3 pr-3">Movimento</th>
                            <th class="pb-3 pr-3">Nota</th>
                            <th class="pb-3 text-right">Valor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($transactions as $transaction)
                            <tr>
                                <td class="py-3 pr-3 whitespace-nowrap">{{ $transaction->occurred_at->format('d/m/Y') }}
                                </td>
                                <td class="py-3 pr-3">{{ $transaction->type === 'deposit' ? 'Depósito' : 'Levantamento' }}
                                </td>
                                <td class="py-3 pr-3 text-slate-500">{{ $transaction->note ?: '—' }}</td>
                                <td
                                    class="py-3 text-right whitespace-nowrap font-semibold {{ $transaction->type === 'deposit' ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $transaction->type === 'deposit' ? '+' : '−' }}{{ number_format($transaction->amount, 0, ',', '.') }}
                                    Kz</td>
                        </tr>@empty<tr>
                                <td colspan="4" class="py-8 text-center text-slate-500">Ainda não existem movimentos.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $transactions->links() }}</div>
        </section>
        <section class="card p-5 sm:p-6 xl:col-span-2">
            <h3 class="font-bold">Registar movimento</h3>
            <p class="mt-1 text-sm text-slate-500">Adiciona uma poupança ou regista um levantamento.</p>
            <form method="POST" action="{{ route('projects.transactions.store', $project) }}" class="mt-5 space-y-4"
                data-ajax-form>@csrf<div data-form-feedback class="hidden rounded-xl px-4 py-3 text-sm" role="alert"
                    aria-live="polite"></div>
                <div><label class="label" for="type">Tipo de movimento</label><select class="field" name="type"
                        id="type" required>
                        <option value="deposit" @selected(old('type') === 'deposit')>Depósito / adicionar dinheiro</option>
                        <option value="withdrawal" @selected(old('type') === 'withdrawal')>Levantamento / retirar dinheiro</option>
                    </select></div>
                <div><label class="label" for="amount">Valor (Kz) *</label><input class="field" name="amount"
                        id="amount" type="number" min="1" step="1" value="{{ old('amount') }}"
                        placeholder="Ex.: 2000" required></div>
                <div><label class="label" for="occurred_at">Data e hora *</label><input class="field" name="occurred_at"
                        id="occurred_at" type="datetime-local"
                        value="{{ old('occurred_at', now()->format('Y-m-d\TH:i')) }}" required></div>
                <div><label class="label" for="note">Observação</label><input class="field" name="note"
                        id="note" maxlength="500" value="{{ old('note') }}" placeholder="Ex.: poupança do dia">
                </div>
                <button class="btn-primary w-full">Guardar movimento</button>
            </form>
            <div class="mt-5 rounded-xl bg-slate-50 p-4 text-sm dark:bg-slate-800/70">
                <p class="font-semibold">Dica</p>
                <p class="mt-1 leading-6 text-slate-500">O saldo é calculado automaticamente. Não será possível retirar mais
                    dinheiro do que o saldo disponível.</p>
            </div>
            <form method="POST" action="{{ route('projects.destroy', $project) }}"
                data-confirm="Eliminar este projeto também elimina o histórico de movimentos. Esta ação não pode ser desfeita."
                data-ajax-form class="mt-5">@csrf @method('DELETE')<div data-form-feedback
                    class="mb-3 hidden rounded-xl px-4 py-3 text-sm" role="alert" aria-live="polite"></div><button
                    class="w-full rounded-xl border border-rose-200 px-4 py-2.5 text-sm font-semibold text-rose-600 hover:bg-rose-50 dark:border-rose-900 dark:hover:bg-rose-950/30">Eliminar
                    projeto</button></form>
        </section>
    </div>
@endsection
