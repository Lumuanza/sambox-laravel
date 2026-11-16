@extends('layouts.app')
@section('title', 'Novo projeto')
@section('heading', 'Novo projeto')
@section('content')
<div class="mx-auto max-w-3xl"><div class="mb-6"><h2 class="text-2xl font-bold">Define um novo objetivo</h2><p class="mt-2 text-sm text-slate-500">Estabelece uma meta clara e acompanha cada passo.</p></div><form method="POST" action="{{ route('projects.store') }}" class="card p-5 sm:p-8" data-ajax-form>@include('projects._form', ['submitLabel' => 'Criar projeto'])</form></div>
@endsection
