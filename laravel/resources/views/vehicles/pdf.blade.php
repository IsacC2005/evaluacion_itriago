<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <style>
    body{font-family:DejaVu Sans, sans-serif;color:#1e293b;font-size:11px}
    h1{font-size:18px;margin:0 0 4px}
    .meta{color:#64748b;font-size:10px;margin-bottom:14px}
    table{width:100%;border-collapse:collapse}
    th{background:#1e293b;color:#fff;padding:7px;text-align:left;font-size:10px}
    td{padding:6px 7px;border-bottom:1px solid #cbd5e1}
    tr:nth-child(even) td{background:#f1f5f9}
    .right{text-align:right}
  </style>
</head>
<body>
  <h1>Inventario de Vehículos</h1>
  <div class="meta">Generado: {{ now()->format('d/m/Y H:i') }} — {{ $vehicles->count() }} registro(s)</div>
  <table>
    <thead>
      <tr><th>Marca</th><th>Modelo</th><th>Año</th><th>Patente</th><th>Categoría</th><th>Color</th><th class="right">Precio</th><th>Estado</th></tr>
    </thead>
    <tbody>
      @foreach($vehicles as $v)
      <tr>
        <td>{{ $v->brand }}</td>
        <td>{{ $v->model }}</td>
        <td>{{ $v->year }}</td>
        <td>{{ $v->license_plate }}</td>
        <td>{{ $v->category->name }}</td>
        <td>{{ $v->color ?: '-' }}</td>
        <td class="right">$ {{ number_format($v->price, 2) }}</td>
        <td>{{ $statuses[$v->status] ?? $v->status }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
