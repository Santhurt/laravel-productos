# Controllers

Notas utiles sobre los controladores

## Rutas faltantes

Se puede especificar una accion en caso de que un recurso no se encuentre, por defecto
devuelve 404, pero se puede usar el closure `missing` para realizar una accion distinta:

```
use App\Http\Controllers\PhotoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

Route::resource('photos', PhotoController::class)
    ->missing(function (Request $request) {
        return Redirect::route('photos.index');
    });
```

En este caso se redirige a una pagina distinta (puede ser un mensaje personalizado de no
encontrado)

## Model binding

Se puede usar **route model binding** para hacer mas limpias los controladores:

```
php artisan make:controller PhotoController --model=Photo --resource
```

Este es el comando que debi ejecutar al principio xd. El route model binding es simplemente
para poner instancias del modelo directamente en el controlador, por ejemplo, sin esa flag
el metodo show se ve asi:

```php
public function show(string $id)
{
    $producto = Producto::findOrFail($id); 
    return view('productos.show', compact('producto'));
}
```

Aqui utilzamos directamente un metodo para buscar el producto que queremos. 
En cambio, con route model binding, se ve de la siguiente forma:

```
public function show(Producto $producto) // <-- ¡Cambio aquí!
{
    // Ahora puedes usar `$producto` directamente, sin buscarlo
    return view('productos.show', compact('producto'));
}
```

Hace el proceso mas sencillo.

## Partial resource routes

Se pueden especificar los metodos particulares que debe manejar un controlador:

```php
use App\Http\Controllers\PhotoController;

Route::resource('photos', PhotoController::class)->only([
    'index', 'show'
]);

Route::resource('photos', PhotoController::class)->except([
    'create', 'store', 'update', 'destroy'
]);
```

## Crear un controlador de api

Si se quiere crear un controlador para una api, se deben de excluir los metodos
create y edit (que generalmente solo devuelven una vista). Para eso se ejecuta
el siguiente comando al momento de crear un controlador:

```
php artisan make:controller PhotoController --api
```

## Nested resources

Se pueden crear "nested resources" de la siguiente forma:

```php
use App\Http\Controllers\PhotoCommentController;

Route::resource('photos.comments', PhotoCommentController::class);
```

La ruta para este recurso sera el siguiente:

```
/photos/{photo}/comments/{comment}
```

## Definir mas Rutas

Si se quieren definir rutas ademas de las que salen por defecto, se deben de añadir
antes del `Route::resource` metodo. Por ejemplo:

```php
use App\Http\Controller\PhotoController;

Route::get('/photos/popular', [PhotoController::class, 'popular']);
Route::resource('photos', PhotoController::class);
```


## Singleton resources

Se pueden crear recursos de "una sola instancia", por ejemplo, un usuario puede tener
un perfil, pero por lo general no puede tener multiples perfiles.

Para crearlo se hace lo siguiente:

```php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::singleton('profile', ProfileController::class);
```

Se crearan los siguiente metodos/rutas:

| Verb      | URI             | Action | Route Name      |
|-----------|-----------------|--------|-----------------|
| GET       | /profile        | show   | profile.show    |
| GET       | /profile/edit   | edit   | profile.edit    |
| PUT/PATCH | /profile        | update | profile.update  |


Tambien se pueden crear singleton con rutas nesteadas

```php
Route::singleton('photos.thumbnail', ThumbnailController::class);
```

***Photos*** tendra los mismos metodos de siempre, pero thumbnail sera un recurso singleton.
Se creran las siguientes rutas:

| Verb      | URI                                   | Action | Route Name                |
|-----------|---------------------------------------|--------|---------------------------|
| GET       | /photos/{photo}/thumbnail             | show   | photos.thumbnail.show     |
| GET       | /photos/{photo}/thumbnail/edit        | edit   | photos.thumbnail.edit     |
| PUT/PATCH | /photos/{photo}/thumbnail             | update | photos.thumbnail.update   |

