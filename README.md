# Alxarafe Project Template

![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-blueviolet?style=flat-square)
![License](https://img.shields.io/badge/license-GPL--3.0--or--later-blue?style=flat-square)
![Static Analysis](https://img.shields.io/badge/static%20analysis-PHPStan-blue?style=flat-square)
![Code Style](https://img.shields.io/badge/code%20style-PSR--12-orange?style=flat-square)

[🇪🇸 Leer versión en español](README_ES.md)

This is a base template for creating new projects using the **Alxarafe** microframework. It includes a standardized structure with Docker, folders for modules, tests, and utility scripts.

## Project Structure

- `.docker/`: Docker configurations (PHP, Nginx).
- `Modules/`: Directory for application modules.
- `Tests/`: Unit and integration tests.
- `bin/`: Executable scripts for project management.
- `public/`: Web entry point and static assets.
- `scripts/`: Utility PHP scripts (asset publishing, etc.).
- `templates/`: Blade template fragments and layouts.
- `config/`: Configuration files and routes.

## Prerequisites

- Docker and Docker Compose installed.
- Git.

## Getting Started (Quick Setup)

Follow these steps to start a new project based on this template:

### 1. Clone the template or create a new repository
If you are using this as a GitHub template, just create a new repo. Otherwise, clone this repository:

```bash
git clone <template-url> my-new-project
cd my-new-project
```

### 2. Environment Configuration
Copy the example environment variables file and adjust it to your needs:

```bash
cp .env.example .env
```

Edit the `.env` file to define:
- `PROJECT_NAME`: Your project name (used for containers).
- `NGINX_HTTP_PORT`: The port where you want the web to be accessible (e.g., 8080).
- `MARIADB_PORT`: The port to access the database from outside (e.g., 3307).

### 3. Application Configuration
Copy the configuration example file:

```bash
cp config/config.json.example config/config.json
```

Ensure the connection data in `config/config.json` matches those defined in your `.env`. By default, the database host is `db` (the service name in `docker-compose.yml`).

### 4. Start the Containers
Start the development environment with Docker Compose:

```bash
docker-compose up -d --build
```

This will download the necessary images and build the PHP container.

### 5. Install Composer Dependencies
Run the Composer package installation inside the container:

```bash
docker-compose exec php composer install
```

### 6. Run Migrations
Run the initial migrations to prepare the database:

```bash
./bin/run_migrations.sh
```

### 7. Access the Application
Once the previous steps are completed, you can access:
- **Web**: `http://localhost:<NGINX_HTTP_PORT>`
- **PHPMyAdmin**: `http://localhost:<PHPMYADMIN_PORT>`

## Development

### Utility Scripts in `bin/`
- `./bin/docker_start.sh`: Starts the containers.
- `./bin/run_tests.sh`: Runs PHPUnit.
- `./bin/run_migrations.sh`: Runs Alxarafe migrations.

### Creating Modules
Modules should be placed in the `Modules/` folder following the Alxarafe pattern. Don't forget to register the routes in `config/routes.php`.

### Module Regeneration
If you add new modules or change structures, you can force regeneration by accessing:
`http://localhost:<NGINX_HTTP_PORT>/?action=regenerate`

## License
This project is free software under the GPL-3.0-or-later license.
