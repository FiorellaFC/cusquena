<?php
// app/controllers/BalancesController.php
require_once __DIR__.'/../models/Balances.php';
class BalancesController {
    private $pdo; public function __construct($pdo){ $this->pdo=$pdo; }

    public function lubricentro(){
        require_role(['admin','secretaria']);
        $from=$_GET['from'] ?? null; $to=$_GET['to'] ?? null;
        $m=new Balances($this->pdo);
        json_response($m->lubricentro($from,$to));
    }
    public function general(){
        require_role(['admin','secretaria']);
        $from=$_GET['from'] ?? null; $to=$_GET['to'] ?? null;
        $m=new Balances($this->pdo);
        json_response($m->general($from,$to));
    }
}
