<?php

class TemperaturaMora
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function dohvatiSve()
    {
        $sql = "SELECT * FROM temperature_mora
                ORDER BY datum_vrijeme DESC";

        $rezultat = $this->db->query($sql);

        $temperature = [];

        if ($rezultat) {
            while ($red = $rezultat->fetch_assoc()) {
                $temperature[] = $red;
            }
        }

        return $temperature;
    }

    public function dodaj($lokacija, $temperatura, $datumVrijeme)
    {
        $lokacija = $this->db->real_escape_string($lokacija);
        $temperatura = (float) $temperatura;

        $sql = "INSERT INTO temperature_mora (lokacija, temperatura, datum_vrijeme)
                VALUES ('$lokacija', $temperatura, '$datumVrijeme')";

        return $this->db->query($sql);
    }
}