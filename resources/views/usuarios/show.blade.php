@extends('layouts.app')
@section('content')
<h1>Detalle del Usuario</h1>
<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $usuario->nombre }}</h5>
        <p class="card-text">
            <strong>Email:</strong> {{ $usuario->email }}
        </p>
    </div>
</div>
<br>
<a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Volver</a>
<a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-warning">Editar</a>
@endsection