<?php

class TemperaturaZrakaController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function handle($request)
    {
        header('Content-Type: application/json; charset=utf-8');

        $id = $request->getId();

        $model = new TemperaturaZraka($this->db);

        if ($id == null) {
            $temperature = $model->dohvatiSve();
        } else {
            $temperature = $model->dohvatiPoGradu($id);
        }

        echo json_encode($temperature, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function handleTrenutne()
    {
        header('Content-Type: application/json; charset=utf-8');

        $model = new TemperaturaZraka($this->db);
        $temperature = $model->dohvatiTrenutne();

        echo json_encode($temperature, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}