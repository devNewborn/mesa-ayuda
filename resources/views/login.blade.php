<x-layout.app>
    <x-slot:title>
        Login
    </x-slot>
    <form action="{{ route('login.validate') }}" method="post">
        @csrf
        <x-form.input name='email' label='Correo:' type="email" />
        <x-form.input name='password' label='Contraseña:' type='password' />
        <x-form.checkbox name="remember" label="Recordarme" />
        <button type="submit">Iniciar sesión</button>
    </form>
</x-layout.app>