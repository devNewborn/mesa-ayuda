<x-layout.app>
    <x-slot:title>
        Detalle ticket
    </x-slot>
    <div>
        <a href="{{ route('panel') }}">Volver al listado de tickets</a>
    </div>
    <h1>{{ $ticket->titulo }}</h1>
    <p>{{ $ticket->descripcion }}</p>
    @can('close', $ticket)
    @if($ticket->estado !== \App\Enums\TicketStatus::Cerrado)
    <form action="{{ route('tickets.close', $ticket) }}" method="post">
        @csrf
        <button type="submit">Cerrar ticket</button>
    </form>
    @endif
    @endcan
    @can('delete', $ticket)
    <form action="{{ route('tickets.destroy', $ticket) }}" method="post">
        @csrf
        @method('DELETE')
        <button type="submit">Borrar ticket</button>
    </form>
    @endcan
    <div>
        <b>Usuario:</b>
        <span>{{ $ticket->creator->name }}</span>
    </div>
    <div>
        <b>Agente:</b>
        @if($ticket->estado !== \App\Enums\TicketStatus::Cerrado && auth()->user()->can('assign', $ticket))
        <form action="{{ route('tickets.assign', $ticket) }}" method="post">
            @csrf
            @method('PATCH')
            <select name="agent_id" id="agent_id">
                <option value="">Selecciona un agente</option>
                @foreach($agents as $agent)
                <option value="{{ $agent->id }}" @selected((int) old('agent_id', $ticket->agent_id) === $agent->id)>{{ $agent->name }}</option>
                @endforeach
            </select>
            <button type="submit">Asignar agente</button>
            @error('agent_id')
            <div>
                <span>{{ $message }}</span>
            </div>
            @enderror
        </form>
        @else
        <span>{{ $ticket->agent->name ?? 'No asignado' }}</span>
        @endif
    </div>
    <div>
        <b>Estado:</b>
        <span>{{ $ticket->estado->label() }}</span>
    </div>
    <div>
        <b>Prioridad:</b>
        <span>{{ $ticket->prioridad->label() }}</span>
    </div>
    @session('message')
    <div>
        <span>{{ $value }}</span>
    </div>
    @endsession
</x-layout.app>