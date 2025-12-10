@extends('layouts.master')

@section('title', 'Titulo de la página')

@section('sidebar')
    <p>Esto se añadirá al master sidebar.</p>
@endsection

@section('content')
    <p>id = {{$id}}</p>
    <p> username = {{$username}}</p>
    @if(count($articles) != 0)
        @foreach($articles as $article)
            <p> Articulo = {{$article}}</p>
        @endforeach
    @else
        <p>No hay articulos</p>
    @endif

@endsection
