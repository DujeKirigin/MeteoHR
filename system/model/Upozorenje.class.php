<?php

class Upozorenje
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function dohvatiSve()
    {
        $sql = "SELECT * FROM upozorenja ORDER BY id ASC";
        $rezultat = $this->db->query($sql);

        $upozorenja = [];

        if ($rezultat) {
            while ($red = $rezultat->fetch_assoc()) {
                $upozorenja[] = $red;
            }
        }

        return $upozorenja;
    }

    public function obrisiSve()
    {
        $this->db->query("DELETE FROM upozorenja");
        $this->db->query("ALTER TABLE upozorenja AUTO_INCREMENT = 1");

        return true;
    }

    public function dodaj($podrucje, $dogadjaj, $opis)
    {
        $podrucje = $this->db->real_escape_string($podrucje);
        $dogadjaj = $this->db->real_escape_string($dogadjaj);
        $opis = $this->db->real_escape_string($opis);

        $sql = "INSERT INTO upozorenja (podrucje, dogadjaj, opis)
                VALUES ('$podrucje', '$dogadjaj', '$opis')";

        return $this->db->query($sql);
    }
}