@extends('layouts.app')
@section('title', $category->exists ? 'Editar categoría' : 'Nueva categoría')
@section('content')
<div class="page-head"><h1>{{ $category->exists ? 'Editar categoría' : 'Nueva categoría' }}</h1></div>
<div class="card" style="max-width:560px">
  <form method="post" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">
    @csrf
    @if($category->exists) @method('PUT') @endif
    <div style="margin-bottom:16px">
      <label>Nombre</label>
      <input name="name" value="{{ old('name', $category->name) }}" required>
      @error('name')<div class="field-error">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:16px">
      <label>Descripción</label>
      <textarea name="description" rows="3">{{ old('description', $category->description) }}</textarea>
    </div>
    <div class="actions">
      <button class="btn btn-primary">Guardar</button>
      <a class="btn btn-ghost" href="{{ route('categories.index') }}">Cancelar</a>
    </div>
  </form>
</div>
@endsection
