
# RPG Inventory API

API REST desarrollada en Laravel para gestionar personajes, items e inventario de un juego RPG.

---

## Descripción

La API permite registrar usuarios, crear personajes y gestionar su inventario a través de movimientos (loot, drop, equip, unequip). El inventario no se almacena directamente, sino que se calcula en tiempo real a partir del historial de movimientos. Además, se registran logs de las acciones principales en MongoDB.

---

## Tecnologías

- **PHP 8 + Laravel 11**
- **MySQL** — base de datos principal
- **MongoDB** — registro de logs
- **Laravel Sanctum** — autenticación por tokens

---

## Instalación
```bash
git clone 
cd 
composer install
cp .env.example .env
php artisan key:generate
```

Configura las variables de base de datos en `.env`, luego ejecuta:
```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

---

## Endpoints principales

| Método | Ruta | Descripción |
|--------|------|-------------|
| POST | `/api/register` | Registro de usuario |
| POST | `/api/login` | Login |
| POST | `/api/logout` | Logout |
| GET | `/api/characters` | Lista de personajes del usuario |
| POST | `/api/characters` | Crear personaje |
| GET | `/api/characters/{id}` | Ver personaje |
| GET | `/api/characters/{id}/inventory` | Inventario calculado por movimientos |
| GET | `/api/characters/{id}/equipment` | Equipamiento actual por slot |

---

## Decisiones técnicas

El inventario se calcula sumando y restando movimientos por item, sin necesidad de una tabla propia. El equipamiento se determina revisando el último movimiento de tipo `equip` o `unequip` por slot. Los logs se escriben en MongoDB con `action`, `user_id`, `metadata` y `created_at`.

---

## Vídeo demo

https://drive.google.com/file/d/1y7M4vwwuquEaONWcs3fHUTwl649_al55/view?usp=sharing

---

## Autores

Marc Fernandez y Pau Alcaraz
