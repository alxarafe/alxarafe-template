#!/bin/bash
# Description: Runs database seeders.

echo "Running Alxarafe Seeders..."
docker-compose exec php php scripts/run_seeders.php
