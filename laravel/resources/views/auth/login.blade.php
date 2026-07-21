@extends('layouts.app')
@section('title', 'Ingresar')
@section('content')
<div style="max-width:400px;margin:8vh auto">
  <div style="text-align:center;margin-bottom:24px">
    <div style="font-size:26px;font-weight:800;color:#4f46e5">◆ InvenLaravel</div>
    <p style="color:#64748b;margin-top:6px">Sistema de inventario de vehículos</p>
  </div>
  <div class="card">
    @if($errors->any())<div class="alert error">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('login') }}">
      @csrf
      <div style="margin-bottom:16px">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@admin.com" required autofocus>
      </div>
      <div style="margin-bottom:20px">
        <label>Contraseña</label>
        <input type="password" name="password" placeholder="password" required>
      </div>
      <button class="btn btn-primary" style="width:100%">Ingresar</button>
    </form>
    <p style="margin-top:16px;font-size:13px;color:#64748b;text-align:center">Demo: admin@admin.com / password</p>
  </div>
</div>
@endsection
