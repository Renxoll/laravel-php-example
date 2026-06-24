<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos</title>
</head>
<body>
    <h1>Lista de Productos</h1>

    <a href="{{ route('productos.create') }}">Agregar Producto</a>

    @if ($productos->isEmpty())
        <p>No hay productos registrados.</p>
    @else
        @foreach ($productos as $producto)
            <div>
                <p><strong>{{ $producto->nombre }}</strong> - ${{ $producto->precio }}</p>
                <p>{{ $producto->descripcion }}</p> <p><strong>{{$producto->categoria->nombre}}</strong></p>



                <a href="{{ route('productos.edit', $producto) }}">Editar</a>

                <form action="{{ route('productos.destroy', $producto) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>

                <form action="{{ route('productos.store') }}" method="POST">
                    @csrf

                    <input type="text" name="nombre" placeholder="Nombre">
                    @error('nombre')
                    <span style="color:red">{{ $message }}</span>
                    @enderror

                    <input type="number" name="precio" placeholder="Precio">
                    @error('precio')
                        <span style="color:red">{{ $message }}</span>
                    @enderror

                    <button type="submit">Guardar</button>
                </form>
            </div>
            <hr>
        @endforeach
    @endif
</body>
</html>
