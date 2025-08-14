<x-app title="Crear producto" header="Nuevo producto">
    <x-form :action="route('productos.store')" method="POST" button_text="Crear producto">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" value="{{old('nombre')}}" class="form-control">
        </div>

        <div class="mb-3">
            <label for="nombre" class="form-label">Descripcion</label>
            <textarea name="descripcion" class="form-control"> {{old('descripcion')}}</textarea>
        </div>

        <div class="mb-3">
            <label for="nombre" class="form-label">Precio</label>
            <input type="number" name="precio" value="{{old('precio')}}" class="form-control">
        </div>
    </x-form>
</x-app>
