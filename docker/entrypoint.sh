#!/bin/sh
set -e

# Package discovery and config caching need the real environment, which only
# exists at runtime, so they run here instead of during the image build.
php artisan package:discover --ansi
php artisan config:cache
php artisan migrate --force

exec php artisan serve --host 0.0.0.0 --port "${PORT:-10000}"
