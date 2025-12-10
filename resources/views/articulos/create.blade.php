@php
    $editing = isset($article);
@endphp

@extends('layouts.app')

@section('title', 'Crear Producto')

@section('content')
    <h2>{{ $editing ? 'Editar Artículo: ' . $article->title : 'Crear Nuevo Artículo' }}</h2>

    @if($errors->any())
        <ul class="errors-list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form action="{{ $editing ? route('articulos.update', $article->id) : route('articulos.store') }}" method="POST">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div>
            <label for="name">Título</label>
            <input type="text" id="name" name="name" value="{{ old('name', $editing ? $article->title : '') }}" required>
            @error('title') <p class="text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description">Contenido</label>
            <textarea id="description" name="description" required>{{ old('description', $editing ? $article->body : '') }}</textarea>
            @error('content') <p class="text-red-500">{{ $message }}</p> @enderror
        </div>

        <input type="submit" value="Guardar Producto" />
        <a href="{{ route('articulos.index') }}" class="btn" style="background-color: #7f8c8d; margin-left: 10px;">Cancelar</a>
    </form>
@endsection
