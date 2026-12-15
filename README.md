# Gestor de campañas publicitarias

Aplicación web para gestión de campañas en pantallas digitales (Megaled y Mupi, con 5 slots por medio) con sus respectivas partes importantes: 
- Inventario de medios
- Campañas
- Reservas con validación de artes
- Reporte PDF.

## Herramientas utilizadas

- **Backend:** Laravel 12 (API REST) con MySQL
- **Frontend:** Vue 3 (JavaScript) con Vite, CSS propio
- PHP 8.2 o superior, con las extensiones `pdo_mysql`, `mbstring`, `openssl`, `fileinfo` y `gd`
- Composer 2
- MySQL 8
- Node 24 o superior y npm
- Git

## Instrucciones para ejecutarlo

**1. Clonar el repositorio desde GitHub**

```bash
git clone https://github.com/usuario/ad-campaign-manager.git 
```

**2. Base de datos** 

Crear una base vacía en MySQL:

```sql
CREATE DATABASE ad_campaigns CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**3. Instalación de herramientas con composer para el backend** (terminal 1):

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Editar el archivo `.env` y escribir la contraseña del root MySQL en `DB_PASSWORD`.

**3.1. Migración de datos de php a Mysql e inicialización del servidor php**

Los datos de ejemplo que necesita, ya se encuentra en la carpeta de Seeders. Lo unico que debe hacer es ejecutar estos comandos uno por uno dentro de la carpeta del backend.

En el caso de las imagenes de prueba, se encontraran en la carpeta de "Sample-arts", y de no ser el caso, se encontraran en su correo tambíen, por si no aparecen en el proyecto.

```bash
cd .\ad-campaign-manager\backend\
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Enlace predeterminado: `http://localhost:8000`. 

El seeder carga 6 medios, 2 campañas con 4 reservas, y genera la carpeta `sample-arts/` en la raíz del repositorio.

**4. Instalación de archivos de npm y la inicialización del servidor en Frontend** (terminal 2):

```bash
cd frontend
npm install
npm run dev
```

Enlace predeterminado: `http://localhost:5173`.

### Importante: Se debe mantener las dos terminales (Backend y Frontend) con el servidor corriendo para que la prueba funcione correctamente.

## Estructura

| Carpeta | Contenido |
|---|---|
| `backend/` | API Laravel: modelos, migraciones, seeders, controladores, Form Requests y Resources |
| `frontend/` | Aplicación Vue: pantallas, rutas y capa de acceso a la API |
| `sample-arts/` | Artes de prueba: los `ok-` deben aceptarse y los `error-` rechazarse |
| `sample-reports/` | PDFs de ejemplo generados por la aplicación |

## Endpoints

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/api/screens` | Inventario, con filtros `type`, `country`, `city` y `resolution` (ej. `1920x1080`) |
| GET | `/api/campaigns` | Lista de campañas |
| POST | `/api/campaigns` | Crea una campaña |
| GET | `/api/campaigns/{id}` | Campaña con sus reservas y total |
| GET | `/api/campaigns/{id}/available-screens` | Medios con slots libres en las fechas de la campaña |
| POST | `/api/campaigns/{id}/bookings` | Reserva un medio con su arte (`multipart/form-data`: `screen_id`, `art`) |
| GET | `/api/campaigns/{id}/report` | Descarga el reporte PDF |

## Reglas de negocio

- Máximo 5 slots por medio (pantalla) y día; una reserva solo se acepta si hay al menos un slot libre en cada día de la campaña, contando inicio y fin.
- Una campaña ocupa un slot por medio (pantalla) durante todas sus fechas.
- La fecha final no puede ser anterior a la inicial.
- El arte debe ser JPG o PNG; sus dimensiones se leen del archivo. Debe tener la misma proporción que el medio y una resolución igual o mayor.
- Total de cada línea = precio diario × días (USD). El precio pactado se copia a la reserva al crearla y no cambia si luego cambia la tarifa del medio.

## Decisiones principales

- Decidí mantener una estructura sencilla, utilizando Vue3 (Javascript) y CSS
- `screens`: es la tabla de medios.
- Las validaciones viven en Form Requests.
- Las reglas de la dimensiones del arte se encuentra en el modelo `Screen` y en el controlador de reservas.
- Las respuestas de la API usan API Resources para tener un formato consistente.
- Mantuve separado el frontend (JavaScript, CSS, HTML, Vue3) y el backend (Laravel 12 y MySQL) en la raíz del proyecto.
- Las opciones de Docker y Nuxt 4 (opcionales) las omiti durante el desarrollo de este proyecto.
- Durante el desarrollo de este proyecto, he utilizado la IA como herramienta de apoyo, y a su ves, procuré revisar y comprender progresivamente el código generado, especialmente en donde se involucra mucho Laravel y Vue.
- He mantenido la desición de que el proyecto este enfocado en resolver correctamente las necesidades planteadas.

## Limitaciones

- Los mensajes de commit y de validación del backend están en inglés.
- No hay edición ni borrado de campañas o reservas, ni pruebas automáticas.

## Uso de IA

**Para qué la usé:** Para este prueba o propyecto, utilice Claude AI como guía paso a paso. Me propuso la estructura del proyecto y el código de cada pieza y me explicó qué hacía cada parte.

De mi parte, mi participación fue trasladar el código, no sin antes revisarlo, probar el código en el proyecto y ejecutar la aplicación. Ante las tecnologias de Laravel y Vue, es en donde sufri complicaciones, en el aspecto de comprender el código, debido a que son tecnologias que no habia utilizado antes pero que poco a poco comprendí su sintaxis y lógica en el código que Claude AI genero.

Además, le propuse un prompt para darme ideas sobre la estructura de este mismo README.md, el cual me dio ciertas sugerencias el cual acepte, y del cuál yo modifique a mi gusto.

**Una sugerencia que se corrigió:** Inicialmente se planteó manejar un número de slot individual para cada reserva. Sin embargo, al revisar los requisitos de la prueba, se determinó que no era necesario asignar un número específico: cada campaña ocupa un slot por medio durante todo su período.

**Decisiones que tomé yo:**
- Decidí concentrar el desarrollo en las funcionalidades solicitadas por la prueba, dejando fuera tecnologías opcionales como Docker y Nuxt 4.
- Trabajé con un único repositorio que contiene el backend y el frontend en carpetas separadas, utilizando JavaScript y CSS propio en Vue para evitar complejidad adicional.
- Realicé pruebas manuales de los endpoints y de las pantallas para comprobar que las funcionalidades respondieran correctamente y corregir los errores encontrados.
- Además de implementar las soluciones propuestas por la IA, procuré tratar de entender la lógica detras del área del backend en el proyecto (Sintaxis de Laravel y la comunicación con MySQL) y la comunicación entre Laravel y Vue.