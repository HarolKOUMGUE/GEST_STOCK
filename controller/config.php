<?php
require_once '../model/db.php';
$config = $pdo->query("SELECT * FROM configurations WHERE id=1")->fetch();
if (!$config) {
    $config = [
        'devise' => 'F',
        'format_date' => 'd/m/Y',
        'format_heure' => 'H:i'
    ];
}