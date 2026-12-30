<x-layout.app>
    <x-slot:title>Panel</x-slot>
    <h1>Panel</h1>
    @can('create', \App\Models\Ticket::class)
    <a href="{{ route('tickets.create') }}">Registrar ticket</a>
    @endcan
    @session('message')
    <div>
        <span>{{ $value }}</span>
    </div>
    @endsession
    <x-ticket.table-list :$tickets />
</x-layout.app>