# Reto Técnico — ToDo App

Evaluación de Desarrollador FullStack: aplicación de registro de tareas con API REST en PHP, frontend web en Angular y app móvil con Ionic + Capacitor que funciona sin conexión.

## Stack

| Capa | Tecnología |
|------|-----------|
| API REST | PHP 8.5 (Docker, servidor embebido) |
| Base de datos | MariaDB 11.4 (compatible MySQL) en Docker |
| Frontend web | Angular 18 (standalone, lazy loading) |
| App móvil | Ionic 8 + Capacitor 8 + Angular |
| Almacenamiento móvil | SQLite nativo (@capacitor-community/sqlite) |
| Autenticación | JWT HS256 con expiración (firebase/php-jwt) |
| Arquitectura | Hexagonal + CQRS + SOLID |

## Estructura

```
eva/
├── api/                    # API REST PHP
│   ├── public/index.php    # router + bootstrap
│   ├── src/
│   │   ├── Domain/         # entidades e interfaces (puertos)
│   │   ├── Application/    # Commands/Queries + handlers (CQRS)
│   │   ├── Infrastructure/ # MySQL, JWT, hashing (adaptadores)
│   │   └── Api/            # controllers, router, middleware
│   ├── database/init.sql   # schema (se ejecuta solo al crear el volumen)
│   └── docker/php/         # Dockerfile
├── web/                    # frontend Angular
├── mobile/                 # app Ionic + Capacitor
│   ├── android/            # proyecto nativo (generado)
│   └── docker/android/     # imagen con Node + Java + Android SDK
├── docker-compose.yml
└── Makefile
```

## Requisitos

- Docker + Docker Compose
- Node 22 (recomendado vía nvm)
- make

## Arranque desde cero

```bash
git clone git@github.com:elmerson7/evalaucion.git
cd evalaucion

make up       # levanta API + base de datos (primera vez descarga imágenes)
make setup    # instala dependencias de web y mobile
```

### API

```bash
make up
```

Queda en `http://localhost:8080` y la base de datos en el puerto `3308` (usuario `eva` / contraseña `eva`, base `eva`).

### Frontend web

```bash
make web
```

Abre `http://localhost:4200`, crea una cuenta y listo.

### App móvil (navegador)

```bash
make mobile
```

Abre `http://localhost:8100` (modo web del plugin SQLite).

### APK Android

```bash
make apk
```

Compila dentro del contenedor `android` (Node 22 + Java 21 + Android SDK). El APK queda en:

```
mobile/android/app/build/outputs/apk/debug/app-debug.apk
```

También se puede abrir `mobile/android` en Android Studio y compilar desde ahí.

### Detener / resetear

```bash
make down      # detiene los contenedores
make reset     # borra la base de datos y vuelve a crearla
```

## Endpoints

| Método | Ruta | Descripción |
|--------|------|-------------|
| POST | /api/register | Crear usuario |
| POST | /api/login | Login y generar JWT |
| GET | /api/tasks | Listar tareas del usuario (JWT) |
| POST | /api/tasks | Crear tarea (JWT) |
| PUT | /api/tasks/{id} | Actualizar tarea (JWT) |
| PATCH | /api/tasks/{id}/complete | Marcar tarea como completada (JWT) |
| DELETE | /api/tasks/{id} | Eliminar tarea (JWT) |

Ejemplo:

```bash
curl -X POST http://localhost:8080/api/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Juan","email":"juan@test.com","password":"secreto1"}'

curl -X POST http://localhost:8080/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"juan@test.com","password":"secreto1"}'

curl http://localhost:8080/api/tasks \
  -H "Authorization: Bearer <token>"
```

## Arquitectura de la API

- **Hexagonal**: el dominio no conoce la infraestructura. Los casos de uso (Application) dependen de interfaces (puertos) definidas en Domain, implementadas por adaptadores en Infrastructure (PDO/MySQL, JWT, bcrypt).
- **CQRS**: las escrituras pasan por commands (`RegisterUserCommand`, `CreateTaskCommand`, ...) y las lecturas por queries (`LoginQuery`, `ListTasksQuery`), despachados por un bus.
- **SOLID**: cada clase tiene una responsabilidad (handlers, repositorios, servicios de auth, controllers).
- Las rutas protegidas validan el JWT en un middleware; el token expira según `JWT_TTL` (1 hora por defecto) y se configura con variables de entorno (`DB_HOST`, `JWT_SECRET`, etc.).

## App móvil offline

- Todas las operaciones se guardan en SQLite local con una bandera `pending` y la acción (`created`, `updated`, `deleted`).
- Al recuperar conexión (listener de red), sincroniza: sube los cambios pendientes a la API y luego baja las tareas del servidor para reconciliar.
- Un chip en la pantalla principal indica el estado: en línea / sin conexión, y tocándolo fuerzas la sincronización.

## Base de datos

Se usa MariaDB en lugar de MySQL: mismo protocolo y sintaxis, imagen más liviana. El schema (`api/database/init.sql`) se ejecuta automáticamente la primera vez que se crea el volumen. Para usar MySQL real solo cambia la imagen en `docker-compose.yml`.