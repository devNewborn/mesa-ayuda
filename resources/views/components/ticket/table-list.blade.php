<table>
    <thead>
        <tr>
            <th>Titulo</th>
            <th>Estado</th>
            <th>Prioridad</th>
            <th>Usuario</th>
            <th>Agente</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tickets as $ticket)
        <tr>
            <td>{{ $ticket->titulo }}</td>
            <td>{{ $ticket->estado->label() }}</td>
            <td>{{ $ticket->prioridad->label() }}</td>
            <td>{{ $ticket->creator->name }}</td>
            <td>{{ $ticket->agent?->name ?? 'No asignado' }}</td>
            <td>
                <a href="{{route('tickets.show', $ticket)}}">Detalle</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">
                No hay tickets registrados
            </td>
        </tr>
        @endforelse
    </tbody>
</table>