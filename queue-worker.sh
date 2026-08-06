#!/usr/bin/env bash

#sleep 240

# Start the queue worker
php artisan queue:work --queue=$1 --memory 2048 --timeout=120
