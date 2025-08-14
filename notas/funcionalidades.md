# Funcionalidades interesantes

En este archivo se listan algubnas funcionalidades del framework que pueden ser utiles

## Reegular expressions constrains

Se pueden definir reglas directamente en los parametros de las rutas, estas
generalmente funcionan por medio de expresiones regulares. El framework
tiene algunos helpers para los casos mas utiles

```php
Route::get('/user/{id}/{name}', function (string $id, string $name) {

    // ...

})->whereNumber('id')->whereAlpha('name');

 

Route::get('/user/{name}', function (string $name) {

    // ...

})->whereAlphaNumeric('name');

 

Route::get('/user/{id}', function (string $id) {

    // ...

})->whereUuid('id');

 

Route::get('/user/{id}', function (string $id) {

    // ...

})->whereUlid('id');

 

Route::get('/category/{category}', function (string $category) {

    // ...

})->whereIn('category', ['movie', 'song', 'painting']);

 

Route::get('/category/{category}', function (string $category) {

    // ...

})->whereIn('category', CategoryEnum::cases());
```

Tambien se pueden aplicar global constraints 

```php
use Illuminate\Support\Facades\Route;

/**
 * Bootstrap any application services.
 */
public function boot(): void
{
    Route::pattern('id', '[0-9]+');
}
```


