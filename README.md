# Ejercicio-MVC-Core

## Pulso | Comisiones por vendedor

**[Abrir la aplicación en Render](https://pulso-mvc-joel.onrender.com/)**

Joel Chico · Ingeniería Web · UDLA

Implementación en Laravel 12 basada en el ejercicio de [Video-MVC](https://github.com/JossuEL55/Video-MVC). Los nombres, fechas y porcentajes son ejemplos propios. La aplicación es de consulta y no necesita Node ni Vite.

## Ejecución local

En la carpeta ya configurada basta con ejecutar `php artisan serve` y abrir http://127.0.0.1:8000.

Para una instalación nueva en PowerShell usa PHP 8.2 o 8.3 con pdo_sqlite, mbstring y Composer. Ejecuta desde la raíz extraída:

```powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
New-Item database/database.sqlite -ItemType File
php artisan migrate --seed
php artisan test
php artisan serve
```

## Recorrido para la exposición

1. Abre / y muestra el equipo, las 16 ventas de noviembre de 2026 y las tres reglas.
2. En routes/web.php, GET /comisiones dirige la consulta al controlador. En app/Http/Controllers/ComisionController.php muestra la validación y whereBetween, que incluye ambas fechas.
3. En app/Models/Vendedor.php explica la relación uno a muchos. En app/Models/Venta.php muestra cómo se selecciona el umbral más alto alcanzado y se redondea cada pago en centavos.
4. En resources/views/comisiones.blade.php señala el formulario, los totales y el detalle desplegable. El CSS está en public/pulso.css.
5. Filtra del 1 al 12 de noviembre de 2026 y abre Camila Ruiz. Sus ventas de $300, $500 y $1.200 producen $6, $25 y $96. El total es $127. Filtra solo el 5 para comprobar el límite de $500. Invierte las fechas para mostrar la validación.
6. Después del despliegue, repite la consulta en la URL pública y agrega esa grabación al video antes de publicarlo.

## Render

Usa el Dockerfile en la raíz o importa render.yaml como Blueprint. Genera una clave exclusiva con php artisan key:generate --show y configura APP_KEY como secreto de Render. El puerto es 10000. Comprueba / y /comisiones?inicio=2026-11-05&fin=2026-11-05. SQLite se crea al construir la imagen y los datos de muestra vuelven a su estado inicial con cada despliegue. No guardes información permanente en ese disco.

