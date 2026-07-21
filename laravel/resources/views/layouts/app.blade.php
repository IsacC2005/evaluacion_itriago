<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Inventario') · Laravel</title>
  <style>
    :root{--bg:#f5f6fa;--card:#fff;--indigo:#4f46e5;--indigo-d:#4338ca;--text:#1e293b;--muted:#64748b;--border:#e2e8f0;--danger:#e11d48;}
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'Inter',system-ui,sans-serif;background:var(--bg);color:var(--text)}
    a{text-decoration:none;color:inherit}
    .navbar{background:var(--indigo);color:#fff;padding:0 32px;display:flex;align-items:center;gap:28px;height:60px;box-shadow:0 2px 8px rgba(79,70,229,.25)}
    .navbar .brand{font-weight:800;font-size:19px;letter-spacing:-.3px}
    .navbar a.nav{color:rgba(255,255,255,.8);font-weight:500;padding:6px 0;border-bottom:2px solid transparent}
    .navbar a.nav:hover,.navbar a.nav.active{color:#fff;border-color:#fff}
    .navbar .right{margin-left:auto;display:flex;align-items:center;gap:16px;font-size:14px}
    .container{max-width:1200px;margin:32px auto;padding:0 32px}
    .page-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}
    h1{font-size:24px;font-weight:800;letter-spacing:-.4px}
    .btn{display:inline-block;padding:10px 18px;border-radius:8px;font-weight:600;font-size:14px;cursor:pointer;border:none;transition:.15s}
    .btn-primary{background:var(--indigo);color:#fff}.btn-primary:hover{background:var(--indigo-d)}
    .btn-ghost{background:#fff;color:var(--indigo);border:1px solid var(--border)}
    .btn-ghost:hover{border-color:var(--indigo)}
    .btn-danger{background:var(--danger);color:#fff}
    .btn-sm{padding:6px 12px;font-size:13px}
    .card{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:24px;box-shadow:0 1px 3px rgba(0,0,0,.04)}
    table{width:100%;border-collapse:collapse}
    th,td{padding:13px 14px;text-align:left;border-bottom:1px solid var(--border);font-size:14px}
    th{font-size:12px;text-transform:uppercase;letter-spacing:.5px;color:var(--muted)}
    tbody tr:hover{background:#f8fafc}
    .badge{padding:4px 11px;border-radius:999px;font-size:12px;font-weight:600}
    .badge.available{background:#dcfce7;color:#16a34a}
    .badge.maintenance{background:#fef3c7;color:#d97706}
    .badge.sold{background:#e2e8f0;color:#475569}
    input,select,textarea{width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:8px;font-size:14px;font-family:inherit;background:#fff;color:var(--text)}
    input:focus,select:focus,textarea:focus{outline:none;border-color:var(--indigo);box-shadow:0 0 0 3px rgba(79,70,229,.12)}
    label{display:block;margin-bottom:6px;font-size:13px;color:var(--muted);font-weight:600}
    .filters{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;align-items:end}
    .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
    .form-grid .full{grid-column:1/-1}
    .alert{padding:12px 16px;border-radius:8px;margin-bottom:18px;font-size:14px}
    .alert.success{background:#dcfce7;color:#166534}
    .alert.error{background:#ffe4e6;color:#be123c}
    .actions{display:flex;gap:8px}
    .field-error{color:var(--danger);font-size:12px;margin-top:4px}
    .empty{text-align:center;padding:44px;color:var(--muted)}
  </style>
</head>
<body>
  @auth
  <nav class="navbar">
    <span class="brand">◆ InvenLaravel</span>
    <a class="nav {{ request()->routeIs('vehicles.*') ? 'active' : '' }}" href="{{ route('vehicles.index') }}">Vehículos</a>
    <a class="nav {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Categorías</a>
    <div class="right">
      <span>{{ auth()->user()->email }}</span>
      <form method="post" action="{{ route('logout') }}">@csrf
        <button class="btn btn-ghost btn-sm">Salir</button>
      </form>
    </div>
  </nav>
  @endauth
  <div class="container">
    @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert error">{{ session('error') }}</div>@endif
    @yield('content')
  </div>
</body>
</html>
