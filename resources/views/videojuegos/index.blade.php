<h1>Lista de Videojuegos</h1>
<a href="{{ route('videojuegos.create') }}">Nuevo Juego</a>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

<table border="1">
    <thead>
        <tr>
            <th>Título</th>
            <th>Plataforma</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($videojuegos as $juego)
        <tr>
            <td>{{ $juego->titulo }}</td>
            <td>{{ $juego->plataforma }}</td>
            <td>{{ $juego->precio }} €</td>
            <td>
                <a href="{{ route('videojuegos.edit', $juego->id) }}">Editar</a>
                <form action="{{ route('videojuegos.destroy', $juego->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>