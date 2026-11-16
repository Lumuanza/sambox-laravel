<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::where('user_id', $request->user()->id)->with('project');

        if ($type = $request->query('type')) {
            if (in_array($type, ['deposit', 'withdrawal'], true)) $query->where('type', $type);
        }
        if ($from = $request->query('from')) $query->whereDate('occurred_at', '>=', $from);
        if ($to = $request->query('to')) $query->whereDate('occurred_at', '<=', $to);

        $transactions = $query->latest('occurred_at')->paginate(15)->withQueryString();
        return view('transactions.index', compact('transactions'));
    }

    public function store(Request $request, Project $project)
    {
        abort_unless($project->user_id === $request->user()->id, 404);

        $data = $request->validate([
            'type' => ['required', 'in:deposit,withdrawal'],
            'amount' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'occurred_at' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $project, $data) {
            // Bloqueia o projeto durante a validação do saldo para evitar levantamentos concorrentes.
            $lockedProject = Project::whereKey($project->id)->lockForUpdate()->firstOrFail();
            $balance = (int) $lockedProject->transactions()->where('type', 'deposit')->sum('amount')
                - (int) $lockedProject->transactions()->where('type', 'withdrawal')->sum('amount');

            if ($data['type'] === 'withdrawal' && (int) $data['amount'] > $balance) {
                throw ValidationException::withMessages([
                    'amount' => 'O levantamento não pode ser superior ao saldo disponível ('.number_format($balance, 0, ',', '.').' Kz).',
                ]);
            }

            $lockedProject->transactions()->create([
                'user_id' => $request->user()->id,
                'type' => $data['type'],
                'amount' => $data['amount'],
                'occurred_at' => $data['occurred_at'],
                'note' => $data['note'] ?? null,
            ]);
        });

        $message = $data['type'] === 'deposit' ? 'Depósito registado.' : 'Levantamento registado.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'redirect' => route('projects.show', $project)], 201);
        }

        return back()->with('success', $message);
    }
}
