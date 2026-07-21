@extends('layouts.app')
@section('title', 'Categorías')
@section('content')
<div class="page-head">
  <h1>Categorías</h1>
  <a class="btn btn-primary" href="{{ route('categories.create') }}">+ Nueva categoría</a>
</div>
<div class="card">
  <table>
    <thead><tr><th>Nombre</th><th>Descripción</th><th>Vehículos</th><th></th></tr></thead>
    <tbody>
      @forelse($categories as $c)
      <tr>
        <td>{{ $c->name }}</td>
        <td>{{ $c->description ?: '—' }}</td>
        <td>{{ $c->vehicles_count }}</td>
        <td class="actions">
          <a class="btn btn-ghost btn-sm" href="{{ route('categories.edit', $c) }}">Editar</a>
          <form method="post" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('¿Eliminar categoría?')">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Eliminar</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="4"><div class="empty">Aún no hay categorías.</div></td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
