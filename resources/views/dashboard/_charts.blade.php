<section class="mt-6 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-white">Estatísticas da poupança</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">Acompanha os teus movimentos e objetivos.</p>
        </div>
        <button type="button" id="refresh-dashboard-charts"
            class="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
            <i class="fa-solid fa-rotate-right" aria-hidden="true"></i>
            Atualizar
        </button>
    </div>

    <div id="dashboard-charts-error"
        class="hidden rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-200"
        role="alert"></div>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h3 class="mb-4 font-semibold text-slate-800 dark:text-slate-100">Evolução do saldo</h3>
            <div class="relative h-72"><canvas id="sambox-savings-chart" aria-label="Evolução do saldo líquido"></canvas></div>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h3 class="mb-4 font-semibold text-slate-800 dark:text-slate-100">Depósitos vs. levantamentos</h3>
            <div class="relative h-72"><canvas id="sambox-movements-chart" aria-label="Comparação de depósitos e levantamentos"></canvas></div>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 xl:col-span-2">
            <h3 class="mb-4 font-semibold text-slate-800 dark:text-slate-100">Progresso dos objetivos</h3>
            <div class="relative h-80"><canvas id="sambox-goals-chart" aria-label="Progresso dos objetivos de poupança"></canvas></div>
        </article>
    </div>
</section>
