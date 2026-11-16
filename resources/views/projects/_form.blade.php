@csrf
<div data-form-feedback class="mb-4 hidden rounded-xl px-4 py-3 text-sm" role="alert" aria-live="polite"></div>
<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2"><label class="label" for="name">Nome do projeto *</label><input class="field" id="name"
            name="name" required maxlength="120" value="{{ old('name', $project->name) }}"
            placeholder="Ex.: Comprar uma TV"></div>
    <div><label class="label" for="target_amount">Valor da meta (Kz) *</label><input class="field" id="target_amount"
            name="target_amount" type="number" min="1" step="1" required
            value="{{ old('target_amount', $project->target_amount) }}" placeholder="50000"></div>
    <div><label class="label" for="category">Categoria</label><select class="field" id="category" name="category">
            <option value="">Selecionar categoria</option>
            @foreach(['Carro', 'Casa', 'Tecnologia', 'Educação', 'Viagem', 'Negócio', 'Emergência', 'Outro'] as $category)
                <option value="{{ $category }}" @selected(old('category', $project->category) === $category)>{{ $category }}
            </option>@endforeach
        </select></div>
    <div><label class="label" for="target_date">Data desejada</label><input class="field" id="target_date"
            name="target_date" type="date" min="{{ now()->toDateString() }}"
            value="{{ old('target_date', $project->target_date?->format('Y-m-d')) }}"></div>
    <div class="sm:col-span-2"><label class="label" for="description">Descrição (opcional)</label><textarea
            class="field" id="description" name="description" rows="4" maxlength="2000"
            placeholder="Por que este objetivo é importante?">{{ old('description', $project->description) }}</textarea>
    </div>
</div>
<div class="mt-6 flex flex-wrap gap-3"><button class="btn-primary">{{ $submitLabel ?? 'Guardar projeto' }}</button><a
        href="{{ route('projects.index') }}" class="btn-secondary">Cancelar</a></div>
