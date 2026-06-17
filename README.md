# Books API

API REST de libros desarrollada con Symfony 7.4 


## Instalacion

Instalar dependencias:

```bash
composer install
```

Si es necesario, limpiar la cache:

```bash
php bin/console cache:clear
```

## Ejecutar El Proyecto

Con Symfony CLI:

```bash
symfony server:start
```

O con el servidor integrado de PHP:

```bash
php -S localhost:8000 -t public
```

## Endpoints

### Buscar Libros

```http
GET /api/books?query=quijote
```

Respuesta correcta:

```json
{
  "data": [
    {
      "id": 2000,
      "title": "Don Quijote",
      "authors": [
        {
          "name": "Cervantes Saavedra, Miguel de",
          "birth_year": 1547,
          "death_year": 1616
        }
      ],
      "subjects": []
    }
  ]
}
```

### Obtener Libro Por ID

```http
GET /api/books/2000
```

Respuesta si existe:

```json
{
  "data": {
    "id": 2000,
    "title": "Don Quijote",
    "authors": [],
    "subjects": []
  }
}
```

Respuesta si no existe:

```json
{
  "error": "Book not found."
}
```

## Documentacion OpenAPI

La API esta documentada con NelmioApiDocBundle.


```text
http://localhost:8000/api/doc
```



## Cache

Las peticiones a Gutendex se cachean usando el componente de cache de Symfony.

En entorno local se usa cache de filesystem.

## Tests Unitarios

Ejecutar PHPUnit:

```bash
php bin/phpunit
```

Estos tests validan los casos de uso de la aplicacion.

## Tests Funcionales Con Behat

Ejecutar Behat:

```bash
DEFAULT_URI=http://localhost ./vendor/bin/behat -c behat.yml.dist
```

Los escenarios estan en:

```text
features/books.feature
```

Validan:

- busqueda de libros
- busqueda vacia
- detalle de libro por ID
- libro inexistente


## Rutas Disponibles


Rutas principales:

```text
GET /api/books
GET /api/books/{id}
GET /api/doc
GET /api/doc.json
```
