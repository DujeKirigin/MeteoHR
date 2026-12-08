<?php

class TemperaturaMoraController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function handle()
    {
        header('Content-Type: application/json; charset=utf-8');

        $model = new TemperaturaMora($this->db);
        $temperature = $model->dohvatiSve();

        echo json_encode($temperature, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}