# Request

El objeto request representa la peticion que se le hace al servidor. Estos son
algunas de las funcionalidades que tiene:

## Parseo al recibir la peticion

Se puede estraer un parametro parseandolo directamente:

```php
$name = $request->string('name')->trim();
```

Funciona tambien para los siguientes tipos (verificar documentacion para mas detalles)

- integer
- boolean
- array
- date

## Traer propiedades dinamicas

Cuando el formulario tenga un campo `name`, se puede traer de la siguiente forma:

```php
$name = $request->string('name')->trim();
```

Si no se encuentra buscara directamente en la url


## Traer solo una porcion de la informacion

Con esto se puede filtar los datos que se traen del payload

```php
$input = $request->only(['username', 'password']);

$input = $request->only('username', 'password');

$input = $request->except(['credit_card']);

$input = $request->except('credit_card');
```

## Verificar que un valor existe

Lo que el titulo dice, verificar si un valor esta presente en la peticion

```php
if ($request->has('name')) {
    // ...
}
```

Tambien esta el metodo `hasAny` para verificar si existe algun valor especificado

```php
if ($request->hasAny(['name', 'email'])) {
    // ...
}
```

Y el metodo `whenHas` ejecutara un closure cuando la peticion tenga un determinado valor

```php
$request->whenHas('name', function (string $input) {
    // ...
});
```

Tambien se puede poner otra closure si se quiere ejecutar una tarea distinta en caso
de que no exista el valor

## Verificacion de campos vacios

Para verificar si un campo esta vacio:

```php
if ($request->filled('name')) {
    // ...
}
```

En caso contrario se puede usar `isNotFilled`

***UTIL***, si se quiere verificar lo anterior para varios campos, se puede hacer lo siguiente

```php
if ($request->isNotFilled(['name', 'email'])) {
    // ...
}
```

Tambien esta el metodo `anyFilled`, que devuelve true si alguno de los campos no es vacio:

```php
if ($request->anyFilled(['name', 'email'])) {
    // ...
}
```

Y de forma equivalente al metodo `has`, tambien se pueden definir closures para cuando
un campo esta lleno

```php
$request->whenFilled('name', function (string $input) {
    // ...
});
```

## Merge aditional input

Para añadir informacion adicional al input, se hace lo siguiente:

```php
$request->merge(['votes' => 0]);
```

## Traer informacion anterior

Para traer informacion anterior de una peticion, se usa el siguiente metodo:

```php
$username = $request->old('username');
```

Aunque se puede hacer directamente con una funcion global para usarlo directamente
en forms

```php
<input type="text" name="username" value="{{ old('username') }}">
```

## Traer cookies

```php
$value = $request->cookie('name');
```

## Traer archivos subidos y manipulacion

```php
$file = $request->file('photo');

$file = $request->photo;
```

Para verificar el path y la extension

```php
$path = $request->photo->path();

$extension = $request->photo->extension();
```

## Guardar un archivo 

```php
$path = $request->photo->store('images');

$path = $request->photo->store('images', 's3');
```
