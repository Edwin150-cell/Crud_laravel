@extends("layouts.main")
@section("contenido")

<div class="container">
    <div class="row">
        <div class="col">

            <h2>Detalles del producto a eliminar</h2>
            <h4>Una vez eliminado el producto, no podrá ser recuperado!!!!!</h4>

            <hr>

            <p><strong>Nombre:</strong> {{ $producto->nombre }}</p>
            <p><strong>Precio:</strong> {{ $producto->precio }}</p>
            <p><strong>Stock:</strong> {{ $producto->stock }}</p>

            <hr>

            <form action="{{ route('producto.destroy', $producto->id) }}" method="post">
                @csrf
                @method("delete")

                <button class="btn btn-danger">
                    Eliminar
                </button>
            </form>

            <a href="{{ route('producto.index') }}" class="btn btn-info mt-3">
                Regresar
            </a>

        </div>
    </div>
</div>

@endsection