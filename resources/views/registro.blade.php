<x-layout.app>
    <x-slot:title>
        Registro
    </x-slot>
    <form action="{{ route('registro.validate') }}" method="post">
        @csrf
        <x-form.input name='name' label='Nombre:' />
        <x-form.input name='email' label='Correo:' />
        <x-form.input name='password' label='Contraseña:' type='password' />
        <x-form.input name='password_confirmation' label='Confirmar Contraseña:' type='password' />
        <div>
            <button type="submit">Registrarse</button>
        </div>
    </form>
</x-layout.app>