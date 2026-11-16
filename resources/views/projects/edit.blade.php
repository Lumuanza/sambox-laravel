@extends('layouts.app')
@section('title', 'Editar projeto')
@section('heading', 'Editar projeto')
@section('content')
<div class="mx-auto max-w-3xl"><div class="mb-6"><h2 class="text-2xl font-bold">Editar objetivo</h2><p class="mt-2 text-sm text-slate-500">Atualiza os detalhes do projeto.</p></div><form method="POST" action="{{ route('projects.update', $project) }}" class="card p-5 sm:p-8" data-ajax-form>@method('PUT')@include('projects._form', ['submitLabel' => 'Guardar alterações'])</form></div>
@endsection
