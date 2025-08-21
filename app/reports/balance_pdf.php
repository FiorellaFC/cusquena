<?php
// app/reports/balance_pdf.php
// Usage: /app/reports/balance_pdf.php?from=YYYY-MM-DD&to=YYYY-MM-DD&type=general|lubricentro
require_once __DIR__.'/../config/config.php';
require_once __DIR__.'/../core/Database.php';
require_once __DIR__.'/../models/Balances.php';

$config = require __DIR__.'/../config/config.php';
$db = new Database($config['db']);
$pdo = $db->pdo();

$from = $_GET['from'] ?? null;
$to = $_GET['to'] ?? null;
$type = $_GET['type'] ?? 'general';

$balances = new Balances($pdo);
$data = ($type==='lubricentro') ? $balances->lubricentro($from,$to) : $balances->general($from,$to);

$html = "<h2>Balance ".htmlspecialchars($type)."</h2>";
if($from && $to){ $html .= "<p>Periodo: ".htmlspecialchars($from)." a ".htmlspecialchars($to)."</p>"; }
$html .= "<pre>".htmlspecialchars(json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE))."</pre>";

require_once __DIR__.'/../../vendor/autoload.php';
use Dompdf\Dompdf;
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("balance_{$type}.pdf");
