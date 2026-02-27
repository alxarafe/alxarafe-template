# Alxarafe Project Template

![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-blueviolet?style=flat-square)
![License](https://img.shields.io/badge/license-GPL--3.0--or--later-blue?style=flat-square)
![Static Analysis](https://img.shields.io/badge/static%20analysis-PHPStan-blue?style=flat-square)
![Code Style](https://img.shields.io/badge/code%20style-PSR--12-orange?style=flat-square)

Esta es una plantilla base para crear nuevos proyectos utilizando el microframework **Alxarafe**. Incluye una estructura estandarizada con Docker, carpetas para módulos, tests, y scripts de utilidad.

## Estructura del Proyecto

- `.docker/`: Configuraciones de Docker (PHP, Nginx).
- `Modules/`: Directorio para los módulos de la aplicación.
- `Tests/`: Pruebas unitarias y de integración.
- `bin/`: Scripts ejecutables para la gestión del proyecto.
- `public/`: Punto de entrada web y activos estáticos.
- `scripts/`: Scripts PHP de utilidad (publicación de assets, etc.).
- `templates/`: Fragmentos de plantillas Blade y layouts.

## Requisitos Previos

- Docker y Docker Compose instalados.
- Git.

## Puesta en Marcha (Instalación desde Cero)

Sigue estos pasos para iniciar un nuevo proyecto basado en esta plantilla:

### 1. Clonar la plantilla o crear un nuevo repositorio
Si estás usando esto como plantilla de GitHub, simplemente crea un nuevo repo. Si no, clona este repositorio:

```bash
git clone <url-de-la-plantilla> mi-nuevo-proyecto
cd mi-nuevo-proyecto
```

### 2. Configuración del entorno
Copia el archivo de ejemplo de variables de entorno y ajústalo a tus necesidades:

```bash
cp .env.example .env
```

Edita el archivo `.env` para definir:
- `PROJECT_NAME`: El nombre de tu proyecto (se usará para los contenedores).
- `NGINX_HTTP_PORT`: El puerto en el que quieres que sea accesible la web (ej: 8080).
- `MARIADB_PORT`: El puerto para acceder a la base de datos desde fuera (ej: 3307).

### 3. Configuración de la aplicación
Copia el archivo de ejemplo de configuración:

```bash
cp config/config.json.example config/config.json
```

Asegúrate de que los datos de conexión en `config/config.json` coincidan con los definidos en tu `.env`. Por defecto, el host de la base de datos es `db` (el nombre del servicio en `docker-compose.yml`).

### 4. Levantar los contenedores
Inicia el entorno de desarrollo con Docker Compose:

```bash
docker-compose up -d --build
```

Esto descargará las imágenes necesarias y construirá el contenedor de PHP.

### 5. Instalar dependencias de Composer
Ejecuta la instalación de paquetes de Composer dentro del contenedor:

```bash
docker-compose exec php composer install
```

### 6. Ejecutar Migraciones
Ejecuta las migraciones iniciales para preparar la base de datos:

```bash
./bin/run_migrations.sh
```

### 7. Acceso a la aplicación
Una vez completados los pasos anteriores, puedes acceder a:
- **Web**: `http://localhost:<NGINX_HTTP_PORT>`
- **PHPMyAdmin**: `http://localhost:<PHPMYADMIN_PORT>`

## Desarrollo

### Scripts de utilidad en `bin/`
- `./bin/docker_start.sh`: Levanta los contenedores.
- `./bin/run_tests.sh`: Ejecuta PHPUnit.
- `./bin/run_migrations.sh`: Ejecuta las migraciones de Alxarafe.

### Creación de Módulos
Los módulos deben colocarse en la carpeta `Modules/` siguiendo el patrón de Alxarafe. No olvides registrar las rutas en `routes.php`.

### Regeneración de Módulos
Si añades nuevos módulos o cambias estructuras, puedes forzar la regeneración accediendo a:
`http://localhost:<NGINX_HTTP_PORT>/?action=regenerate`

## Licencia
Este proyecto es software libre bajo la licencia GPL-3.0-or-later.
