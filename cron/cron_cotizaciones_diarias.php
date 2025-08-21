<?php
// cron/cron_cotizaciones_diarias.php
// Tarea diaria: crear (si no existe) registro de cotización para cada trabajador en la fecha actual con pago=0
require_once __DIR__.'/../app/config/config.php';
require_once __DIR__.'/../app/core/Database.php';

$config = require __DIR__.'/../app/config/config.php';
$db = new Database($config['db']);
$pdo = $db->pdo();

$fecha = date('Y-m-d');
$trabajadores = $pdo->query("SELECT id FROM trabajadores WHERE activo=1")->fetchAll();
$stmt = $pdo->prepare("INSERT IGNORE INTO cotizaciones (trabajador_id, fecha, pago) VALUES (?,?,0)");
foreach($trabajadores as $t){
    $stmt->execute([$t['id'], $fecha]);
}
echo "Cotizaciones del $fecha generadas.\n";
