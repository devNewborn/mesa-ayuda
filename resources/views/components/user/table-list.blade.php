<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
        </tr>
    </thead>
    <tbody>
        @forelse($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role->label() }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="3">
                No hay usuarios registrados
            </td>
        </tr>
        @endforelse
    </tbody>
</table>