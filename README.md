/database/migrations -> conexión a BD/ scripts para modificar BD
/database/factories -> creación de inserciones falsas, definir inserciones
/database/seeder -> inserciones falsas
/app/Models -> Las vistas
/public -> alacenamiento de imágenes y fuentes
/resources -> Los layouts
/routes -> conexión entre páginas.
/vendor/.env -> en gitignore, parámetros de conexión real a la BD

php artisan make:model - > crear modelo
php artisan migrate  ->       migrar datos a bd
            migrate:refresh ->   refrescar nuevos datos a la bd
            tinker  ->  correr terminal de php
php artisan migrate:fresh --seed  -> vaciar bd y volver a hacer seeding
 php artisan db:seed --class=ProductoSeeder -> hacer seeding de la tabla producto

\App\Models\User::first(); -> imprimir primer suario segun algún parámetro
\App\Models\User::get(); -> imprimir usuarios
\App\Models\User::all(); -> imprimir todos los usuarios
\App\Models\User::post(); -> escribir usuario
\App\Models\User::put(); -> update todos los usuarios
\App\Models\User::patch(); -> update un usuario
\App\Models\User::delete(); -> eliminar usuario

