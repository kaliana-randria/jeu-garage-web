#!/bin/bash

echo "Waiting for Laravel app to be ready at http://laravel_app:8001..."

# Boucle jusqu'à ce que Laravel réponde avec HTTP 200
until curl --silent --output /dev/null --write-out "%{http_code}" http://laravel_app:8001 | grep -q 200; do
  echo "Laravel app not ready yet. Sleeping 2s..."
  sleep 2
done

echo "Laravel app is ready! Starting Firestore listener..."
npm start
