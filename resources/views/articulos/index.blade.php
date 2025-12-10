@extends('layouts.app')

@section('title', 'Listado de Productos')

@section('content')

    <h2>Listado de Productos</h2>
    <br>
    @auth
    <a href="{{ route('articulos.crear') }}" class="btn btn-primary">
        Crear
    </a>
    @endauth
    @if($articles->isEmpty())
        <p>No hay productos disponibles.</p>
    @else
        <table>
            <thead>
            <tr>
                <th>Nombre</th>
                <th>Fecha</th>
            </tr>
            </thead>
            <tbody>
            @foreach($articles as $article)
                <tr>
                    <td>
                        <a href="{{ route('articulos.show', ['id' => $article->id]) }}" class="btn btn-primary">
                        {{$article->title}}
                        </a>
                    </td>
                    <td> {{$article->date}}</td>
                    <td>
                        @can('update-article', $article)
                            <a href="{{ route('articulos.edit', $article->id) }}"
                               class="btn btn-sm btn-info">
                                Editar
                            </a>
                        @endcan
                        @auth
                        <form action="{{ route('articulos.destroy', $article->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('¿Confirma que desea eliminar el artículo: {{ $article->id }}?');">
                                Eliminar
                            </button>
                        </form>
                        @endauth
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
