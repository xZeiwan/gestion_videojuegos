<h1>Nuevo Videojuego</h1>
<form action="{{ route('videojuegos.store') }}" method="POST">
    @csrf
    <label>Título:</label>
    <input type="text" name="titulo" required>
    
    <label>Plataforma:</label>
    <input type="text" name="plataforma" required>
    
    <label>Desarrollador:</label>
    <input type="text" name="desarrollador" required>

    <label>Precio:</label>
    <input type="number" name="precio" step="0.01" required>

    <label>Fecha Lanzamiento:</label>
    <input type="date" name="fecha_lanzamiento" required>

    <button type="submit">Guardar</button>
</form>