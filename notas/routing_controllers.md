# Notas sobre el framework y cosas que voy descubriendo

## Compat()

Funcion que se usa en laravel para enviar informacion a las vistas
de forma mas concisa, por ejemplo, en vez de escribir esto:

```php
return view('perfil', [
    'nombre' => $nombre,
    'edad' => $edad
]);
```

Se pude escribir esta forma mas compacta:

```php
return view('perfil', compact('nombre', 'edad'));
```

Php se encarga de crear el array asociativo correspondiente para luego
pasarlo a la vista.


## Redirecciones

Despues de almacenar informacion en la base de datos, se suele incluir esta
linea:

```php
 return redirect()->route('productos.index')->with('success', 'Producto creado exitosamente.');
```

1. `redirect()`: Crea una instancia de `Redirector`. Tiene el objetivo de iniciar una redireccion, en este caso
para redirigirlo a una vista en especifico.

2. `->route('productos.index')`: Especifica la ruta a la que se debe redirigir, en vez de usar la ruta exacta `/productos`
se utilizan los nombres definidos en el archivo de rutas (`web.php`, me imagino)

3. `->with('success', 'Producto creado existosamente')`: Esto aplica algo que se conoce como ***Flashing data***,
se guarda informacion directamente en la session para ser luego utilizada en la vista. Esta informacion se elimina
luego de recagar la pagina. `success` es la clave y `Producto creado existosamente` es el valor.


## Redirecciones (en las rutas)

Se puede usar el metodo `redirect` para redirigir a una ruta, para no tener
que crear un controlador exclusivo para esta funcionalidad.

```php
Route::redirect('/here', '/there');
```

La respuesta por defecto es 301.
