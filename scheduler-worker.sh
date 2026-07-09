#!/usr/bin/env bash

sleep 240

# Start the queue worker
php artisan schedule:work  --verbose --no-interaction
