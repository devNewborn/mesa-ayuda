<table>
    <thead>
        <th>Titulo</th>
        <th>Estado</th>
        <th>Prioridad</th>
        <th>Usuario</th>
        <th>Agente</th>
        <th>Acciones</th>
    </thead>
    <tbody>
        @forelse($tickets as $ticket)
        <tr>
            <td>{{ $ticket->titulo }}</td>
            <td>{{ $ticket->estado->value }}</td>
            <td>{{ $ticket->prioridad }}</td>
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