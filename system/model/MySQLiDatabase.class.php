<?php

class MySQLiDatabase
{
    private $veza;

    public function __construct()
    {
        $config = require __DIR__ . '/../config.inc.php';

        $this->veza = new mysqli(
            $config['host'],
            $config['korisnik'],
            $config['lozinka'],
            $config['baza']
        );

        if ($this->veza->connect_error) {
            die('Greška kod spajanja na bazu: ' . $this->veza->connect_error);
        }

        $this->veza->set_charset('utf8');
    }

    public function getVeza()
    {
        return $this->veza;
    }
}