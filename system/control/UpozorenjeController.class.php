<?php

class UpozorenjeController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function handle()
    {
        header('Content-Type: application/json; charset=utf-8');

        $model = new Upozorenje($this->db);
        $upozorenja = $model->dohvatiSve();

        echo json_encode($upozorenja, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}