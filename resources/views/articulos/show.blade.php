@extends('layouts.app')

@section('title', 'Detalle Producto')

@section('content')
    <h2>Producto: {{ $product->title }}</h2>

    <p><strong>ID:</strong> {{ $product->id }}</p>
    <p><strong>Autor:</strong> {{ $user->name }}</p>
    <p><strong>Descripción:</strong></p>
    <p style="white-space: pre-line;">{{ $product->body ?: 'Sin descripción' }}</p>
    <p><strong>Fecha:</strong> {{ $product->date ?: 'Sin fecha' }}</p>
@endsection
