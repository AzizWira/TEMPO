#!/usr/bin/env bash
# Run on the host after uploading a git archive and preparing shared/.env.
set -euo pipefail
umask 022

release_id="${1:?Pass the release ID (timestamp-commit).}"
[[ "$release_id" =~ ^[0-9]{8}T[0-9]{6}Z-[a-f0-9]{8}$ ]] || { echo 'Invalid release ID'; exit 1; }
app_root="$HOME/apps/tempo"
domain_root="$HOME/domains/tempo.awicode.com"
release="$app_root/releases/$release_id"
archive="$app_root/uploads/$release_id.tar.gz"
public_root="$domain_root/public_html"

test -f "$archive"
test -s "$app_root/shared/.env"
test ! -e "$release"
test -d "$public_root"
# LiteSpeed must be able to traverse these non-secret parent directories.
chmod 755 "$HOME/apps" "$app_root"
mkdir -p "$release" "$app_root/backups" "$app_root/shared/storage/framework/cache/data" "$app_root/shared/storage/framework/sessions" "$app_root/shared/storage/framework/views" "$app_root/shared/storage/logs" "$app_root/shared/storage/app/private" "$app_root/shared/storage/app/public"
tar -xzf "$archive" -C "$release"
cp -a "$release/storage/." "$app_root/shared/storage/"
mv "$release/storage" "$release/storage-skeleton"
ln -s "$app_root/shared/storage" "$release/storage"
ln -s "$app_root/shared/.env" "$release/.env"
chmod 600 "$app_root/shared/.env"
cd "$release"
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --no-progress --no-scripts
# Shared hosting disables proc_open; invoke discovery directly instead of a Composer subprocess.
php artisan package:discover --no-ansi
if ! grep -q '^APP_KEY=base64:' "$app_root/shared/.env"; then
    php artisan key:generate --force --no-ansi
fi
php artisan migrate --force --no-ansi
user_count=$(php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();')
if [ "$user_count" = '0' ]; then
    php artisan db:seed --force --no-ansi
fi
php artisan config:cache --no-ansi
php artisan route:cache --no-ansi
php artisan view:cache --no-ansi
test -s "$release/public/index.php"
test -s "$release/public/images/welcome.webp"
test ! -e "$app_root/backups/public_html-$release_id"

# Preserve the previous document root before pointing the domain at this release.
mv "$public_root" "$app_root/backups/public_html-$release_id"
if ! ln -s "$release/public" "$public_root"; then
    mv "$app_root/backups/public_html-$release_id" "$public_root"
    exit 1
fi
ln -sfn "$release" "$app_root/current"
printf 'Release activated: %s\n' "$release_id"
printf 'Previous document root: %s\n' "$app_root/backups/public_html-$release_id"
