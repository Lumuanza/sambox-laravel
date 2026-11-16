<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::forUser($request->user()->id)
            ->withSum(['transactions as deposits_total' => fn ($q) => $q->where('type', 'deposit')], 'amount')
            ->withSum(['transactions as withdrawals_total' => fn ($q) => $q->where('type', 'withdrawal')], 'amount')
            ->latest();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%"));
        }

        $projects = $query->paginate(9)->withQueryString();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create', ['project' => new Project()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        $project = Project::create($data);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Projeto criado com sucesso.', 'redirect' => route('projects.show', $project)], 201);
        }

        return redirect()->route('projects.show', $project)->with('success', 'Projeto criado com sucesso.');
    }

    public function show(Request $request, Project $project)
    {
        $this->authorizeOwner($request, $project);
        $project->loadSum(['transactions as deposits_total' => fn ($q) => $q->where('type', 'deposit')], 'amount')
            ->loadSum(['transactions as withdrawals_total' => fn ($q) => $q->where('type', 'withdrawal')], 'amount');
        $transactions = $project->transactions()->where('user_id', $request->user()->id)
            ->latest('occurred_at')->paginate(10);

        return view('projects.show', compact('project', 'transactions'));
    }

    public function edit(Request $request, Project $project)
    {
        $this->authorizeOwner($request, $project);
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorizeOwner($request, $project);
        $project->update($this->validated($request));

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Projeto atualizado com sucesso.', 'redirect' => route('projects.show', $project)]);
        }

        return redirect()->route('projects.show', $project)->with('success', 'Projeto atualizado.');
    }

    public function destroy(Request $request, Project $project)
    {
        $this->authorizeOwner($request, $project);
        $project->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Projeto eliminado com sucesso.', 'redirect' => route('projects.index')]);
        }

        return redirect()->route('projects.index')->with('success', 'Projeto eliminado.');
    }

    private function authorizeOwner(Request $request, Project $project): void
    {
        abort_unless($project->user_id === $request->user()->id, 404);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'target_amount' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'target_date' => ['nullable', 'date', 'after_or_equal:today'],
            'category' => ['nullable', 'string', 'max:80'],
        ]);
    }
}
