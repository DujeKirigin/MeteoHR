<?php

class IndexPage
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function show()
    {
        $gradModel = new Grad($this->db);
        $gradovi = $gradModel->dohvatiSve();

        require __DIR__ . '/../view/index.tpl.php';
    }
}