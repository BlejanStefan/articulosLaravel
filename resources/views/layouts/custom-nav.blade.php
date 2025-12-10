<header>
    <h1>Mi Blog de Artículos</h1>
    <nav>
{{-- Enlace siempre visible --}}
<a href="{{ route('articulos.index') }}">Listado de Artículos</a>

{{-- Enlaces para USUARIOS NO CONECTADOS (Públicos) --}}
@guest
    <a href="{{ route('login') }}">Iniciar Sesión</a>
    {{-- Si tienes registro habilitado --}}
    <a href="{{ route('register') }}">Registrarse</a>
@endguest

{{-- Enlaces para USUARIOS CONECTADOS --}}
@auth
    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
        @csrf
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); this.closest('form').submit();">
            Cerrar Sesión
        </a>
    </form>
    @endauth
    </nav>
    </header>
