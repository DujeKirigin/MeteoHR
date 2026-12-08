<?php

require_once __DIR__ . '/system/core.functions.php';

$baza = new MySQLiDatabase();
$db = $baza->getVeza();

$app = new AppCore($db);
$app->run();