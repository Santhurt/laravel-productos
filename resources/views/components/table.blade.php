@props(['productos' => []])
<table class="table shadow p-3 my-3">
    <thead>
        <tr class="text-center">
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripcion</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($productos as $producto)
            <tr class="text-center">
                <td> {{ $producto->id}}</td>
                <td> {{ $producto->nombre }}</td>
                <td> {{ $producto->descripcion }}</td>
                <td> {{ $producto->precio }}</td>
                <td>
                    <a href="{{route('productos.edit', $producto)}}" class="btn btn-warning">Editar</a>

                    <form action="{{ route('productos.destroy', $producto)}}" method="POST" style="display:inline;">
                        @csrf
                        @method("DELETE")

                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Seguro que quieres eliminar este producto')"
                        >Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
           <tr>
                <td class="text-center text-muted" colspan="5">No hay productos registrados</td>
           </tr>
        @endforelse
    </tbody>
</table>
