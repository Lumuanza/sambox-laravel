//import $ from 'jquery';
//import Chart from 'chart.js/auto';

const money = new Intl.NumberFormat('pt-AO', {
    style: 'currency',
    currency: 'AOA',
    maximumFractionDigits: 0
});

let savingsChart;
let movementsChart;
let goalsChart;
let latestData = null;

function isDarkMode() {
    return document.documentElement.classList.contains('dark');
}

function chartColors() {
    const dark = isDarkMode();
    return {
        text: dark ? '#e2e8f0' : '#334155',
        grid: dark ? 'rgba(148,163,184,.18)' : 'rgba(148,163,184,.25)'
    };
}

function commonOptions() {
    const colors = chartColors();
    return {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { labels: { color: colors.text } },
            tooltip: {
                callbacks: {
                    label(context) {
                        const value = typeof context.parsed === 'object'
                            ? (context.parsed.y ?? context.parsed.x ?? 0)
                            : context.parsed;
                        return `${context.dataset.label || context.label}: ${money.format(value)}`;
                    }
                }
            }
        },
        scales: {
            x: { ticks: { color: colors.text }, grid: { color: colors.grid } },
            y: {
                beginAtZero: true,
                ticks: {
                    color: colors.text,
                    callback(value) { return money.format(value); }
                },
                grid: { color: colors.grid }
            }
        }
    };
}

function destroyCharts() {
    [savingsChart, movementsChart, goalsChart].forEach(chart => {
        if (chart) chart.destroy();
    });
}

function renderCharts(data) {
    latestData = data;
    destroyCharts();

    const base = commonOptions();
    const savingsCanvas = document.getElementById('sambox-savings-chart');
    const movementsCanvas = document.getElementById('sambox-movements-chart');
    const goalsCanvas = document.getElementById('sambox-goals-chart');

    savingsChart = new Chart(savingsCanvas, {
        type: 'line',
        data: {
            labels: data.months,
            datasets: [{
                label: 'Saldo líquido acumulado',
                data: data.savings,
                borderColor: '#16a34a',
                backgroundColor: 'rgba(22,163,74,.15)',
                fill: true,
                tension: .3
            }]
        },
        options: base
    });

    movementsChart = new Chart(movementsCanvas, {
        type: 'bar',
        data: {
            labels: data.months,
            datasets: [
                { label: 'Depósitos', data: data.deposits, backgroundColor: '#16a34a' },
                { label: 'Levantamentos', data: data.withdrawals, backgroundColor: '#ef4444' }
            ]
        },
        options: base
    });

    const goalLabels = data.goals.map(goal => goal.name);
    goalsChart = new Chart(goalsCanvas, {
        type: 'bar',
        data: {
            labels: goalLabels,
            datasets: [
                {
                    label: 'Valor poupado',
                    data: data.goals.map(goal => goal.balance),
                    backgroundColor: '#0ea5e9'
                },
                {
                    label: 'Meta',
                    data: data.goals.map(goal => goal.target),
                    backgroundColor: 'rgba(148,163,184,.35)'
                }
            ]
        },
        options: {
            ...base,
            indexAxis: 'y',
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { color: chartColors().text, callback(value) { return money.format(value); } },
                    grid: { color: chartColors().grid }
                },
                y: { ticks: { color: chartColors().text }, grid: { color: chartColors().grid } }
            },
            plugins: {
                ...base.plugins,
                tooltip: {
                    callbacks: {
                        label(context) {
                            return `${context.dataset.label}: ${money.format(context.parsed.x ?? 0)}`;
                        },
                        afterBody(items) {
                            const goal = data.goals[items[0]?.dataIndex];
                            return goal ? `Progresso: ${goal.percentage}%` : '';
                        }
                    }
                }
            }
        }
    });
}

function loadDashboardCharts() {
    $('#dashboard-charts-error').addClass('hidden').text('');

    $.ajax({
        url: '/dashboard/charts-data',
        method: 'GET',
        dataType: 'json',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).done(renderCharts).fail(xhr => {
        const message = xhr.status === 401
            ? 'A sessão terminou. Inicia sessão novamente.'
            : 'Não foi possível carregar os gráficos. Confirma a rota e os nomes das tabelas/campos.';
        $('#dashboard-charts-error').removeClass('hidden').text(message);
    });
}

$(function () {
    if (!document.getElementById('sambox-savings-chart')) return;

    loadDashboardCharts();

    $('#refresh-dashboard-charts').on('click', loadDashboardCharts);

    // Recria os gráficos quando a classe dark é alternada no elemento html.
    const observer = new MutationObserver(() => {
        if (latestData) renderCharts(latestData);
    });
    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class']
    });
});
