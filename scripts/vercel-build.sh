#!/usr/bin/env bash
#
# Build the static export for a static Vercel host.
#
# Vercel's build image ships no PHP, so we fetch a self-contained PHP 8.3 CLI
# (with the extensions Laravel needs, plus Composer) from the npm registry and
# use it to run artisan. Everything the site needs is generated into ./dist,
# which is the project's output directory — PHP never runs at request time, so
# the deployment costs nothing beyond static file storage.
#
# See README.md → "Deploying to Vercel".
set -euo pipefail

readonly PHP_VERSION="8.3"
readonly PHP_PACKAGE="@libphp/amazon-linux-2-v83@0.0.14"
readonly PHP_TARBALL="https://registry.npmjs.org/@libphp/amazon-linux-2-v83/-/amazon-linux-2-v83-0.0.14.tgz"

echo "~~~ Installing a PHP ${PHP_VERSION} runtime"
mkdir -p .php
if curl -fsSL --retry 3 -o .php/php-runtime.tgz "$PHP_TARBALL"; then
  tar -xzf .php/php-runtime.tgz -C .php
  native="$PWD/.php/package/native"
else
  # Same package, through npm if the direct tarball fetch is unavailable.
  npm install --no-save --no-package-lock --no-audit --no-fund "$PHP_PACKAGE"
  native="$PWD/node_modules/@libphp/amazon-linux-2-v83/native"
fi

export LD_LIBRARY_PATH="$native/lib${LD_LIBRARY_PATH:+:$LD_LIBRARY_PATH}"

# The published php.ini is written for Vercel's runtime layout (/var/task);
# retarget extension_dir at wherever we just unpacked, then keep everything
# else — it already loads bcmath, mbstring, pdo_sqlite, intl and the rest.
mkdir -p .php/conf
sed "s#^extension_dir=.*#extension_dir=$native/php/modules#" "$native/php/php.ini" > .php/conf/php.ini
export PHPRC="$PWD/.php/conf/php.ini"

# Put our php on PATH so Composer's `@php artisan ...` scripts find it too.
printf '#!/bin/sh\nexec "%s" "$@"\n' "$native/php/php" > .php/conf/php
chmod +x .php/conf/php
export PATH="$PWD/.php/conf:$PATH"

php -v
php -r 'foreach (["pdo_sqlite", "sqlite3", "mbstring", "bcmath", "fileinfo", "tokenizer", "dom"] as $ext) { if (!extension_loaded($ext)) { fwrite(STDERR, "Missing PHP extension: {$ext}\n"); exit(1); } } echo "PHP extensions OK\n";'

echo "~~~ Installing Composer dependencies"
COMPOSER_ALLOW_SUPERUSER=1 php "$native/php/composer" install \
  --no-interaction --prefer-dist --no-progress --no-dev --optimize-autoloader

echo "~~~ Building front-end assets"
npm run build

# The site is generated from seeders, so a throwaway SQLite file is enough.
# Nothing here outlives the build.
echo "~~~ Preparing build database"
cp .env.example .env

# Where the site will be read from, e.g. https://my-project.vercel.app. The
# export rewrites every URL against it, and the host must serve the site from
# the root of that domain. VERCEL_URL is this deployment's own host, so preview
# builds end up with canonical URLs that actually resolve.
app_host="${VERCEL_PROJECT_PRODUCTION_URL:-${VERCEL_URL:-}}"
if [ -z "$app_host" ]; then
  app_host="localhost"
fi
app_url="https://${app_host}"

# Written into .env rather than passed as shell env so the value is
# unambiguous and visible when debugging a failed build.
sed -i "s#^APP_URL=.*#APP_URL=${app_url}#" .env
sed -i "s#^APP_ENV=.*#APP_ENV=production#" .env
# Optional: a Formspree/Basin endpoint (set it as a Vercel project env var).
# Unset means the contact form is replaced by direct email and WhatsApp links
# rather than posting nowhere.
echo "CONTACT_FORM_ENDPOINT=${CONTACT_FORM_ENDPOINT:-}" >> .env

php artisan key:generate
mkdir -p database storage/framework/cache/data storage/framework/sessions \
  storage/framework/views storage/logs bootstrap/cache
touch database/database.sqlite
php artisan migrate --force
php artisan db:seed --force

echo "~~~ Exporting static site"
php artisan site:export
touch dist/.nojekyll

echo "~~~ Exported dist/ for ${app_url}"
