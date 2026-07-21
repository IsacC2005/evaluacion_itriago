@extends('layouts.app')
@section('title', $vehicle->exists ? 'Editar vehículo' : 'Nuevo vehículo')
@section('content')
<div class="page-head"><h1>{{ $vehicle->exists ? 'Editar vehículo' : 'Nuevo vehículo' }}</h1></div>
<div class="card" style="max-width:720px">
  <form method="post" action="{{ $vehicle->exists ? route('vehicles.update', $vehicle) : route('vehicles.store') }}">
    @csrf
    @if($vehicle->exists) @method('PUT') @endif
    <div class="form-grid">
      <div class="full">
        <label>Categoría</label>
        <select name="category_id" required>
          <option value="">Seleccionar…</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(old('category_id', $vehicle->category_id) == $c->id)>{{ $c->name }}</option>
          @endforeach
        </select>
        @error('category_id')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div><label>Marca</label><input name="brand" value="{{ old('brand', $vehicle->brand) }}" required>@error('brand')<div class="field-error">{{ $message }}</div>@enderror</div>
      <div><label>Modelo</label><input name="model" value="{{ old('model', $vehicle->model) }}" required>@error('model')<div class="field-error">{{ $message }}</div>@enderror</div>
      <div><label>Año</label><input type="number" name="year" value="{{ old('year', $vehicle->year) }}" required>@error('year')<div class="field-error">{{ $message }}</div>@enderror</div>
      <div><label>Patente</label><input name="license_plate" value="{{ old('license_plate', $vehicle->license_plate) }}" required>@error('license_plate')<div class="field-error">{{ $message }}</div>@enderror</div>
      <div><label>Color</label><input name="color" value="{{ old('color', $vehicle->color) }}">@error('color')<div class="field-error">{{ $message }}</div>@enderror</div>
      <div><label>Precio</label><input type="number" step="0.01" name="price" value="{{ old('price', $vehicle->price) }}" required>@error('price')<div class="field-error">{{ $message }}</div>@enderror</div>
      <div class="full">
        <label>Estado</label>
        <select name="status" required>
          @foreach($statuses as $key => $label)
            <option value="{{ $key }}" @selected(old('status', $vehicle->status ?? 'available') === $key)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="actions" style="margin-top:22px">
      <button class="btn btn-primary">Guardar</button>
      <a class="btn btn-ghost" href="{{ route('vehicles.index') }}">Cancelar</a>
    </div>
  </form>
</div>
@endsection
