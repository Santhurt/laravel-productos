# Comandos

Lista de comandos de laravel 


# Migraciones, modelos y controladores

- `php artisan migrate`: Crear una migracion.
- `php artisan make:model Producto -m`: Crea un modelo y su respectivo archivo de migracion.
- `php artisan make:controller ProductoController`: Crea un controlador con sus metodos
principales

# Routing

- `php artisan route:list`: Ver las rutas existentes
- `php artisan route:list -v` y `php artisan route:list -vv`: Ver mas informacion sobre las
rutas (middleware, y middleware groups)
- `php artisan route:list --path=api`: Buscar una ruta que inicie con un determinado URI
