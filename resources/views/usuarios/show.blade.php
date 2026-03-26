@extends('layouts.app')

@section('content')

<h1>Detalle del Usuario</h1>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Información del Usuario</h5>

        <p><strong>ID:</strong> {{ $usuario->id }}</p>
        <p><strong>Nombre:</strong> {{ $usuario->nombre }}</p>
        <p><strong>Email:</strong> {{ $usuario->email }}</p>

        <a href="{{ route('usuarios.index') }}" class="btn btn-primary">
            Volver
        </a>

        <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-warning">
            Editar
        </a>
    </div>
</div>

@endsection