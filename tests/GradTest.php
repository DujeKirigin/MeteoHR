<?php

require_once __DIR__ . '/../system/core.functions.php';

echo "Pokretanje testa za Grad model...\n";

$baza = new MySQLiDatabase();
$db = $baza->getVeza();

$gradModel = new Grad($db);
$gradovi = $gradModel->dohvatiSve();

if (is_array($gradovi)) {
    echo "TEST PROSAO: Metoda dohvatiSve() vraca niz.\n";
} else {
    echo "TEST NIJE PROSAO: Metoda dohvatiSve() ne vraca niz.\n";
}