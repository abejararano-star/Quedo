# Quedo en Laravel

Plataforma de estadías temporales para Quibdó construida con **Laravel 12**, Blade, **PHP 8.5.x** y Composer 2.

## Despliegue en Hostinger desde Git (`public_html`)

1. En **hPanel → Avanzado → Configuración PHP**, selecciona **PHP 8.5** y comprueba `pdo_mysql`, `gd` (con WebP), `mbstring` y `openssl`. Sodium es opcional y permite verificar claves heredadas con scrypt.
2. En **hPanel → Avanzado → Git**, conecta este repositorio (`main`) hacia `public_html` (o usa un dominio con raíz en `public/`). El archivo `.htaccess` en la raíz redirige automáticamente las peticiones hacia `public/` y bloquea el acceso público a `.env`, `storage/`, `app/`, `vendor/`, `database/` y archivos internos.
3. Si Hostinger no instala dependencias automáticamente al desplegar, entra por **SSH** a la carpeta del sitio y ejecuta:
   ```bash
   QUEDO_PHP=/opt/alt/php85/usr/bin/php
   "$QUEDO_PHP" /usr/local/bin/composer2 install --no-dev --optimize-autoloader
   ```
4. Crea una base de datos MySQL/MariaDB y su usuario en **hPanel → Bases de datos**. En **phpMyAdmin**, importa `database/schema/quedo.sql` sobre la base vacía.
5. Copia `.env.example` a `.env` y configura:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://tu-dominio.com`
   - `SESSION_SECURE_COOKIE=true`
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` con los datos de hPanel.
6. Desde SSH en la raíz del proyecto, usa PHP 8.5 para Artisan. Conserva la clave y la base si actualizas una instalación existente:
   ```bash
   QUEDO_PHP=/opt/alt/php85/usr/bin/php
   "$QUEDO_PHP" artisan key:generate --force # Solo para una instalación nueva
   "$QUEDO_PHP" artisan migrate --force
   "$QUEDO_PHP" artisan config:cache
   "$QUEDO_PHP" artisan route:cache
   "$QUEDO_PHP" artisan view:cache
   "$QUEDO_PHP" artisan quedo:crear-admin tu-correo@ejemplo.com # Solo para una instalación nueva
   ```
7. Asegúrate de que el proceso PHP tenga permisos de escritura en `storage/` y `bootstrap/cache/`.

Las nuevas columnas de consentimiento requieren la migración antes de probar el registro. La política y las condiciones aún muestran el estado de borrador. Completa y revisa los textos antes de abrir el registro al público.

## Despliegue alternativo en carpetas separadas (`quedo/` + `public_html/`)

Si prefieres mantener Laravel fuera de `public_html/`:
1. Sube el proyecto a una carpeta hermana de `public_html`, por ejemplo `quedo/`.
2. Copia el contenido de `public/` dentro de `public_html/` y reemplaza `public_html/index.php` por `deploy/hostinger/index.php`.

## Google OAuth y reCAPTCHA v3

1. En Google Cloud, registra como URI de redireccionamiento autorizado: `https://tu-dominio.com/acceso/google/retorno`.
2. Configura `GOOGLE_CLIENT_ID` y `GOOGLE_CLIENT_SECRET` en `.env`.
3. Para reCAPTCHA v3, configura `RECAPTCHA_ENABLED=true`, `RECAPTCHA_SITE_KEY` y `RECAPTCHA_SECRET_KEY`.
4. Ejecuta Artisan con PHP 8.5 y actualiza la caché con `"$QUEDO_PHP" artisan config:cache` tras modificar `.env`.

## Instalación local en Windows

- Código móvil Flutter en [mobile/](mobile/README.md) y documentación en [docs/](docs/PLAN_DESARROLLO.md).
- Para sincronizar con la copia local en XAMPP (`C:\xampp\quedo-laravel-local`), usa `sincronizar-local.ps1` e `iniciar-local.ps1`.
