#!/bin/bash
# Description: Runs database migrations.

echo "Running Alxarafe Migrations..."
docker-compose exec php php scripts/run_migrations.php
