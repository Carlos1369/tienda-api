# 🛒 TiendaApp - API

API REST para E-Commerce construida con **Laravel 12** y **Sanctum**.

## 🚀 Tecnologías

- **Laravel 12** — Framework PHP
- **Laravel Sanctum** — Autenticación con tokens
- **MySQL** — Base de datos relacional
- **PHP 8.2+**

## ✨ Funcionalidades

- 🔐 Autenticación con tokens (registro, login, logout)
- 📦 CRUD completo de productos con filtros y búsqueda
- 🏷️ CRUD completo de categorías
- 🛒 Gestión de pedidos con control de stock
- ✅ Validaciones en todos los endpoints
- 🔓 Rutas públicas y protegidas

## 📋 Endpoints principales

| Método | Ruta | Descripción | Auth |
|--------|------|-------------|------|
| POST | /api/register | Registro de usuario | No |
| POST | /api/login | Inicio de sesión | No |
| POST | /api/logout | Cerrar sesión | Sí |
| GET | /api/productos | Listar productos | No |
| GET | /api/productos?buscar=x | Buscar productos | No |
| GET | /api/productos?categoria_id=1 | Filtrar por categoría | No |
| POST | /api/productos | Crear producto | Sí |
| PUT | /api/productos/{id} | Actualizar producto | Sí |
| DELETE | /api/productos/{id} | Eliminar producto | Sí |
| GET | /api/categorias | Listar categorías | No |
| POST | /api/categorias | Crear categoría | Sí |
| GET | /api/pedidos | Mis pedidos | Sí |
| POST | /api/pedidos | Crear pedido | Sí |

## ⚙️ Instalación

```bash
git clone https://github.com/Carlos1369/tienda-api.git
cd tienda-api
composer install
cp .env.example .env
php artisan key:generate
```

Configura la base de datos en `.env`:

```
DB_CONNECTION=mysql
DB_DATABASE=tienda_db
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate
php artisan install:api
php artisan serve
```

## 🔗 Frontend

El frontend está en: [tienda-react](https://github.com/Carlos1369/tienda-react)

## 👨‍💻 Autor

**Carlos** — Ingeniero en Sistemas Computacionales