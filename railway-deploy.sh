#!/bin/bash

# Railway deployment script
echo "Running Railway deployment tasks..."

# Create database directory if it doesn't exist
mkdir -p database

# Create SQLite database if it doesn't exist
touch database/database.sqlite

# Run migrations
php artisan migrate --force

# Seed states if not already seeded
php artisan db:seed --class=StateSeeder --force

# Seed real 2024 candidates
php artisan db:seed --class=Real2024CandidatesSeeder --force

# Fetch articles for candidates (optional, can take a while)
# php artisan articles:fetch

echo "Deployment tasks completed!"
