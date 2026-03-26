@extends('layouts.app')

@section('content')

<h1>Editar Usuario</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('usuarios.update', $usuario) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input 
            type="text" 
            name="nombre" 
            class="form-control" 
            value="{{ $usuario->nombre }}" 
            required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input 
            type="email" 
            name="email" 
            class="form-control" 
            value="{{ $usuario->email }}" 
            required>
    </div>

    <button type="submit" class="btn btn-primary">
        Actualizar
    </button>

    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
        Cancelar
    </a>
</form>

@endsection