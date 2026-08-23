# 🌴 Catálogo Turístico de El Salvador — Implementación del Patrón MVC en Laravel

¡Bienvenido! Este proyecto es una aplicación web desarrollada en **Laravel** que implementa el patrón arquitectónico **MVC (Modelo - Vista - Controlador)** para listar y visualizar información detallada de destinos turísticos de El Salvador a partir de un archivo JSON.

---

## 📌 Descripción del Caso y Objetivos

La aplicación demuestra el ciclo de vida completo de una petición HTTP en Laravel y el flujo de datos entre las distintas capas del sistema:
- **Enrutamiento (`routes/web.php`):** Captura las peticiones HTTP realizadas por el navegador.
- **Controlador (`DestinoController`):** Recibe la solicitud, gestiona la lógica de negocio y coordina la obtención de datos y la renderización de la interfaz.
- **Modelo (`Destino`):** Encargado del acceso y manipulacion de los datos (lectura y filtrado desde el archivo `destinos.json`).
- **Vista (`Blade Templates`):** Renderiza la información estructurada en HTML para presentársela al usuario.

---

## 🔄 Flujo de Datos y Ciclo de Vida HTTP (MVC)

[ Usuario / Navegador ]
│
│ 1. Petición HTTP (e.g. GET /destinos/1)
▼
[ Route (routes/web.php) ]
│
│ 2. Delega la petición al método correspondiente
▼
[ Controller (DestinoController@show) ]
│
├── 3. Pide información ───► [ Model (Destino) ]
│                                    │
│                                    │ 4. Lee y parsea el archivo
│                                    ▼
│                            [ database/data/destinos.json ]
│                                    │
│◄── 5. Retorna los datos ───────────┘
│
│ 6. Pasa los datos a la vista (resources/views/destinos/show.blade.php)
▼
[ View (Blade) ]
│
│ 7. Devuelve la respuesta HTML procesada
▼
[ Navegador del Usuario ]

---

## 🛠️ Requisitos Previos

Asegúrate de contar con las siguientes herramientas instaladas en tu sistema:
- **PHP** (versión 8.2 o superior)
- **Composer** (gestor de dependencias de PHP)
- **Git**

---

## 🚀 Instrucciones de Instalación y Configuración

Sigue estos pasos para ejecutar la aplicación en tu entorno local:

### 1. Clonar el Repositorio
```bash
git clone [https://github.com/TU_USUARIO/elsalvador-turismo.git](https://github.com/TU_USUARIO/elsalvador-turismo.git)
cd elsalvador-turismo

composer install
cp .env.example .env
php artisan key:generate
# En Windows (PowerShell):
New-Item -Path "database/database.sqlite" -ItemType File -Force

# Ejecutar migraciones iniciales de Laravel:
php artisan migrate
php artisan serve
Accede a la aplicación en tu navegador web ingresando a: http://127.0.0.1:8000

📦 Estructura del Archivo JSON de Datos
Los datos de prueba se almacenan en database/data/destinos.json con la siguiente estructura:

JSON
[
  {
    "id": 1,
    "titulo": "El Boquerón",
    "departamento": "San Salvador",
    "categoria": "Naturaleza",
    "precio": 2.00,
    "descripcion": "Hermoso cráter ubicado en el volcán de San Salvador con clima fresco y senderos."
  },
  {
    "id": 2,
    "titulo": "Playa El Tunco",
    "departamento": "La Libertad",
    "categoria": "Playa",
    "precio": 0.00,
    "descripcion": "Famosa playa ideal para el surf, con vida nocturna y variada gastronomía."
  }
]

Nombre: Alvaro Rodriguez

Desarrollo Web en Laravel Implementación MVC