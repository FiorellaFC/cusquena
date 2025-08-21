# La Cusqueña - Sistema Web (PHP + MySQL + JS)

## Requisitos
- PHP 8.1+ con PDO MySQL, mbstring, gd
- MySQL 8+
- Composer (para Dompdf)

## Instalación
1. Cree la base de datos y tablas:
   ```sql
   CREATE DATABASE la_cusquena CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   Importe `sql/la_cusquena.sql`.

2. Configuración:
   - Copie `app/config/config.php` y ajuste credenciales DB o use variables de entorno `DB_HOST, DB_NAME, DB_USER, DB_PASS`.
   - (Opcional) Configure `BASE_URL` si sirve bajo subcarpeta.

3. Instale Dompdf:
   ```bash
   composer require dompdf/dompdf
   ```

4. Servir:
   - Opción rápida (dev):
     ```bash
     php -S localhost:8080 -t public
     ```
   - En Apache/Nginx, apunte el DocumentRoot a `public/`.


 5. Usuario inicial:
   - Cree usuario admin corriendo:
     ```php
     <?php
     require 'app/config/config.php';
     require 'app/core/Database.php';
     require 'app/models/Users.php';
     $config = require 'app/config/config.php';
     $db = new Database($config['db']);
     $u = new Users($db->pdo());
     $id = $u->create('admin','admin123','admin');
     echo "Admin creado ID=$id\n"; 
     ```
   - Luego borre este script.

## Endpoints clave
- `POST /api/login` `{username,password}`
- `GET /api/me`
- CRUD productos: `GET/POST/PUT/DELETE /api/productos`, `POST /api/compra`, `POST /api/venta`
- Gastos: `GET/POST /api/gastos`
- Trabajadores: `GET/POST/PUT /api/trabajadores`
- Cotizaciones: `GET/POST /api/cotizaciones`
- Préstamos: `POST /api/prestamos`, `POST /api/prestamos/pagar`, `GET /api/prestamos/plan?prestamo_id=ID`
- Recaudos: `GET/POST /api/recaudos`
- Balances: `GET /api/balance/lubricentro`, `GET /api/balance/general`
- PDF: `app/reports/balance_pdf.php?type=general|lubricentro&from=YYYY-MM-DD&to=YYYY-MM-DD`

## CRON
Ejemplo (cada día 06:00):
```
0 6 * * * /usr/bin/php /ruta/la-cusquena/cron/cron_cotizaciones_diarias.php >> /var/log/la-cusquena-cron.log 2>&1
```

## Notas
- Auditoría registra acciones clave en `audit_log`.
- Roles: `admin` tiene control total, `secretaria` no puede borrar ni actualizar productos ni eliminar datos sensibles.
- La seguridad de producción (CORS, CSRF, JWT) puede ampliarse según necesidad.

     $db = new Database($config['db']);
     $u = new Users($db->pdo());
     $u->create('admin','admin123','admin');
     echo "Usuario admin creado\n";
     ```

## Endpoints principales (REST)
Autenticación
- `POST /api/login` `{username, password}`
- `POST /api/logout`
- `GET /api/me`

Lubricentro
- `GET /api/productos`
- `GET /api/productos/{id}`
- `POST /api/productos`
- `PUT /api/productos/{id}` (solo admin)
- `DELETE /api/productos/{id}` (solo admin)
- `POST /api/compra` `{producto_id, cantidad, precio_unit, fecha}`
- `POST /api/venta`  `{producto_id, cantidad, precio_unit, fecha}`

Gastos
- `GET /api/gastos?from=YYYY-MM-DD&to=YYYY-MM-DD`
- `POST /api/gastos` `{concepto, monto, fecha, observacion?}`

Trabajadores & Cotizaciones
- `GET /api/trabajadores`
- `POST /api/trabajadores` `{nombre, cargo?, turno}`
- `PUT /api/trabajadores/{id}`
- `GET /api/cotizaciones?fecha=YYYY-MM-DD`
- `POST /api/cotizaciones` `{trabajador_id, fecha, pago, monto?}`

Préstamos
- `POST /api/prestamos` `{trabajador_id, monto, interes_porcentaje, cuotas, fecha_inicio}`
- `POST /api/prestamos/pagar` `{prestamo_id, nro_cuota, fecha_pago}`
- `GET /api/prestamos/plan?prestamo_id=ID`

Recaudos
- `GET /api/recaudos?tipo=puesto|cancha&from&to`
- `POST /api/recaudos` `{tipo, cliente, fecha, monto, pagado?, observacion?}`

Balances
- `GET /api/balance/lubricentro?from&to`
- `GET /api/balance/general?from&to`

Reportes PDF
- `GET /app/reports/balance_pdf.php?type=general|lubricentro&from&to`

## CRON (cotizaciones diarias)
Ejemplo de entrada crontab para generar cotizaciones todos los días a las 06:00:
```
0 6 * * * /usr/bin/php /ruta/al/proyecto/cron/cron_cotizaciones_diarias.php >> /var/log/cotizaciones_cron.log 2>&1
```

## Notas
- Seguridad básica por sesión; amplíe a JWT si lo requiere.
- Auditoría se registra en cada acción clave.
- Frontend simple en `/public` con HTML+JS (fetch).
- Gráficas en Chart.js incluidas en `dashboard.html` y `balances.html`.
- Imprimir: use `Ctrl/Cmd+P` o botón `Imprimir` en vistas.
