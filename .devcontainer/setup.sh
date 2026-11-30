#!/usr/bin/env bash
# Installs dependencies and runs the test suites for both libraries.
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "$0")/.." && pwd)"

echo "[setup] PHP: installing Composer dependencies..."
cd "$ROOT_DIR/php"
composer install --no-interaction --prefer-dist --quiet
vendor/bin/phpunit

echo "[setup] TypeScript: installing npm dependencies..."
cd "$ROOT_DIR/ts"
npm install --no-audit --no-fund --loglevel=error
npm test

echo "[setup] Done. Both test suites passed."
