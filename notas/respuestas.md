# Respuestas

## Respuestas simples

La forma mas simple de respuesta es la siguiente:

```php
Route::get('/', function () {
    return 'Hello World';
});
```

Tambien se puede devolver: 

- Arrays (seran covertidos a json)
- Objetos de respuesta (Similares a res de express)
- Modelos de Eloquent (Tambien seran convertidos a json)

Se pueden hacer distintas configuracion de headers

```php
return response($content)
    ->header('Content-Type', $type)
    ->header('X-Header-One', 'Header Value')
    ->header('X-Header-Two', 'Header Value');
```

## Redirecciones

La forma mas simple de redirigir es la siguiente:

```php
Route::get('/dashboard', function () {
    return redirect('/home/dashboard');
});
```

Para redirgir a un determinado route, se usa

```
return redirect()->route('login');
```

Se pueden pasar parametros a la ruta asi:

```php
// For a route with the following URI: /profile/{id}

return redirect()->route('profile', ['id' => 1]);
```

O tambien se puede popular directamente la ruta con el modelo

```
// For a route with the following URI: /profile/{id}

return redirect()->route('profile', [$user]);
```

## Redireccion a acciones

Se puede redirigir a una accion en especifico

```php
use App\Http\Controllers\UserController;

return redirect()->action([UserController::class, 'index']);
```

## Redirigir con flashed session data

```php
Route::post('/user/profile', function () {
    // ...

    return redirect('/dashboard')->with('status', 'Profile updated!');
});
```

Luego se puede utilizar esta informacion en blade:

```php
@if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
@endif
```
