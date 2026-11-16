<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardChartsController extends Controller
{
    public function data(): JsonResponse
    {
        $userId = auth()->id();

        // Os movimentos são datados por occurred_at, conforme a migration.
        $start = now()->startOfMonth()->subMonths(5);
        $end = now()->endOfMonth();

        // Obter todos os movimentos até ao fim do mês atual permite calcular
        // o saldo acumulado real, incluindo movimentos anteriores aos 6 meses.
        $transactions = DB::table('transactions')
            ->where('user_id', $userId)
            ->where('occurred_at', '<=', $end)
            ->orderBy('occurred_at')
            ->get(['project_id', 'type', 'amount', 'occurred_at']);

        $monthly = [];
        $balanceBeforePeriod = 0;

        for ($i = 0; $i < 6; $i++) {
            $month = $start->copy()->addMonths($i);
            $key = $month->format('Y-m');
            $monthly[$key] = [
                'label' => $month->translatedFormat('M Y'),
                'deposits' => 0,
                'withdrawals' => 0,
                'net' => 0,
                'savings' => 0,
            ];
        }

        foreach ($transactions as $transaction) {
            $date = Carbon::parse($transaction->occurred_at);
            $key = $date->format('Y-m');
            $amount = (int) $transaction->amount;
            $isDeposit = $transaction->type === 'deposit';
            $movement = $isDeposit ? $amount : -$amount;

            if ($date->lt($start)) {
                $balanceBeforePeriod += $movement;
                continue;
            }

            if (isset($monthly[$key])) {
                if ($isDeposit) {
                    $monthly[$key]['deposits'] += $amount;
                } else {
                    $monthly[$key]['withdrawals'] += $amount;
                }
                $monthly[$key]['net'] += $movement;
            }
        }

        $runningBalance = $balanceBeforePeriod;
        foreach ($monthly as &$monthData) {
            $runningBalance += $monthData['net'];
            $monthData['savings'] = $runningBalance;
        }
        unset($monthData);

        // Objetivos: projects.name e projects.target_amount, conforme migration.
        $projects = DB::table('projects')
            ->where('user_id', $userId)
            ->orderBy('created_at')
            ->get(['id', 'name', 'target_amount']);

        $projectTotals = DB::table('transactions')
            ->select('project_id')
            ->selectRaw("SUM(CASE WHEN type = 'deposit' THEN amount ELSE -amount END) as balance")
            ->where('user_id', $userId)
            ->groupBy('project_id')
            ->pluck('balance', 'project_id');

        $goals = $projects->map(function ($project) use ($projectTotals) {
            $balance = (int) ($projectTotals[$project->id] ?? 0);
            $target = (int) $project->target_amount;
            $percentage = $target > 0 ? round(($balance / $target) * 100, 1) : 0;

            return [
                'name' => $project->name,
                'balance' => $balance,
                'target' => $target,
                'percentage' => max(0, $percentage),
            ];
        })->values();

        return response()->json([
            'months' => array_column(array_values($monthly), 'label'),
            'deposits' => array_column(array_values($monthly), 'deposits'),
            'withdrawals' => array_column(array_values($monthly), 'withdrawals'),
            'savings' => array_column(array_values($monthly), 'savings'),
            'goals' => $goals,
        ]);
    }
}
