@extends('layouts.app')
@section('title', 'Vehículos')
@section('content')
<div class="page-head">
  <h1>Vehículos</h1>
  <div class="actions">
    <a class="btn btn-ghost" href="{{ route('vehicles.pdf', request()->query()) }}">⬇ Exportar PDF</a>
    <a class="btn btn-primary" href="{{ route('vehicles.create') }}">+ Nuevo vehículo</a>
  </div>
</div>

<form method="get" class="card" style="margin-bottom:22px">
  <div class="filters">
    <div><label>Buscar</label><input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Marca, modelo o patente"></div>
    <div><label>Categoría</label>
      <select name="category">
        <option value="">Todas</option>
        @foreach($categories as $c)
          <option value="{{ $c->id }}" @selected(($filters['category'] ?? '') == $c->id)>{{ $c->name }}</option>
        @endforeach
      </select>
    </div>
    <div><label>Estado</label>
      <select name="status">
        <option value="">Todos</option>
        @foreach($statuses as $key => $label)
          <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
        @endforeach
      </select>
    </div>
    <div><label>Año desde</label><input type="number" name="year_min" value="{{ $filters['year_min'] ?? '' }}"></div>
    <div><label>Año hasta</label><input type="number" name="year_max" value="{{ $filters['year_max'] ?? '' }}"></div>
    <div class="actions">
      <button class="btn btn-primary">Filtrar</button>
      <a class="btn btn-ghost" href="{{ route('vehicles.index') }}">Limpiar</a>
    </div>
  </div>
</form>

<div class="card">
  <table>
    <thead><tr><th>Marca</th><th>Modelo</th><th>Año</th><th>Patente</th><th>Categoría</th><th>Precio</th><th>Estado</th><th></th></tr></thead>
    <tbody>
      @forelse($vehicles as $v)
      <tr>
        <td>{{ $v->brand }}</td>
        <td>{{ $v->model }}</td>
        <td>{{ $v->year }}</td>
        <td>{{ $v->license_plate }}</td>
        <td>{{ $v->category->name }}</td>
        <td>$ {{ number_format($v->price, 2) }}</td>
        <td><span class="badge {{ $v->status }}">{{ $v->statusLabel() }}</span></td>
        <td class="actions">
          <a class="btn btn-ghost btn-sm" href="{{ route('vehicles.edit', $v) }}">Editar</a>
          <form method="post" action="{{ route('vehicles.destroy', $v) }}" onsubmit="return confirm('¿Eliminar vehículo?')">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Eliminar</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="8"><div class="empty">No hay vehículos que coincidan con los filtros.</div></td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
