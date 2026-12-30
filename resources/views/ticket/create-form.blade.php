<x-layout.app>
    <x-slot:title>
        Crear ticket
    </x-slot>
    <div>
        <a href="{{ route('panel') }}">Volver al listado de tickets</a>
    </div>
    <form action="{{ route('tickets.store') }}" method="post">
        @csrf
        <x-form.input name="titulo" label="Titulo" />
        <div>
            <label for="descripcion">Descripción</label>
            <br>
            <textarea name="descripcion" id="descripcion" cols="30" rows="6">{{ old('descripcion') }}</textarea>
            @error('descripcion')
                <div><span>{{ $message }}</span></div>
            @enderror
        </div>
        <div>
            <label for="prioridad">Prioridad</label>
            <br>
            <select name="prioridad" id="prioridad">
                <option value="">Selecciona una opción</option>
                @forelse($priorities as $priority)
                <option value="{{ $priority->value }}" @selected(old('prioridad') === $priority->value)>{{ $priority->label() }}</option>
                @empty
                @endforelse
            </select>
            @error('prioridad')
                <div><span>{{ $message }}</span></div>
            @enderror
        </div>
        <div>
            <button type="submit">Crear</button>
        </div>
    </form>
</x-layout.app>