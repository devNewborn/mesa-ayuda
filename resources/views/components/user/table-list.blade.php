<table>
    <thead>
        <th>Nombre</th>
        <th>Email</th>
        <th>Roll</th>
    </thead>
    <tbody>
        @forelse($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role->value }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6">
                No hay usuarios registrados
            </td>
        </tr>
        @endforelse
    </tbody>
</table>