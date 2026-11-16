<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $userId = $request->user()->id;

        $projects = Project::forUser($userId)
            ->withSum(['transactions as deposits_total' => fn ($q) => $q->where('type', 'deposit')], 'amount')
            ->withSum(['transactions as withdrawals_total' => fn ($q) => $q->where('type', 'withdrawal')], 'amount')
            ->latest()
            ->get();

        $totalSaved = (int) $projects->sum(fn ($p) => $p->balance);
        $totalTargets = (int) $projects->sum('target_amount');
        $activeCount = $projects->filter(fn ($p) => $p->balance < $p->target_amount)->count();
        $completedCount = $projects->filter(fn ($p) => $p->balance >= $p->target_amount)->count();

        $recentTransactions = Transaction::where('user_id', $userId)
            ->with('project')
            ->latest('occurred_at')
            ->take(8)
            ->get();

        return view('dashboard', compact(
            'projects', 'totalSaved', 'totalTargets', 'activeCount',
            'completedCount', 'recentTransactions'
        ));
    }
}
