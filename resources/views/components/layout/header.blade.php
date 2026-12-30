<div>
    @auth
    <h2>Hola {{ auth()->user()->name }} - ({{ auth()->user()->role->label() }})</h2>
    <form action="{{ route('logout') }}" method="post">
        @csrf
        <button type="submit">Salir</button>
    </form>
    @endauth

    @guest
    <a href="{{ route('login') }}">Iniciar sesión</a>
    <a href="{{ route('registro') }}">Registrarse</a>
    @endguest
</div>