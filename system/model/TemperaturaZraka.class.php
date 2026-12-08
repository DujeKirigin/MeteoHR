<?php

class TemperaturaZraka
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function dohvatiSve()
    {
        $sql = "SELECT 
                    temperature_zraka.id,
                    gradovi.naziv AS grad,
                    temperature_zraka.temperatura,
                    temperature_zraka.datum_vrijeme
                FROM temperature_zraka
                JOIN gradovi ON temperature_zraka.grad_id = gradovi.id
                ORDER BY temperature_zraka.datum_vrijeme DESC";

        $rezultat = $this->db->query($sql);

        $temperature = [];

        if ($rezultat) {
            while ($red = $rezultat->fetch_assoc()) {
                $temperature[] = $red;
            }
        }
        return $temperature;
    }

    public function dohvatiTrenutne()
    {
        $sql = "SELECT 
                    tz.id,
                    g.naziv AS grad,
                    tz.temperatura,
                    tz.datum_vrijeme
                FROM temperature_zraka tz
                JOIN gradovi g ON tz.grad_id = g.id
                WHERE tz.datum_vrijeme = (
                    SELECT MAX(tz2.datum_vrijeme)
                    FROM temperature_zraka tz2
                    WHERE tz2.grad_id = tz.grad_id
                )
                ORDER BY g.naziv ASC";

        $rezultat = $this->db->query($sql);

        $temperature = [];

        if ($rezultat) {
            while ($red = $rezultat->fetch_assoc()) {
                $temperature[] = $red;
            }
        }

        return $temperature;
    }

    public function dohvatiPoGradu($gradId)
    {
        $gradId = (int) $gradId;

        $sql = "SELECT 
                    temperature_zraka.id,
                    gradovi.naziv AS grad,
                    temperature_zraka.temperatura,
                    temperature_zraka.datum_vrijeme
                FROM temperature_zraka
                JOIN gradovi ON temperature_zraka.grad_id = gradovi.id
                WHERE temperature_zraka.grad_id = $gradId
                ORDER BY temperature_zraka.datum_vrijeme DESC";

        $rezultat = $this->db->query($sql);

        $temperature = [];

        if ($rezultat) {
            while ($red = $rezultat->fetch_assoc()) {
                $temperature[] = $red;
            }
        }
        return $temperature;
    }

    public function dodaj($gradId, $temperatura, $datumVrijeme)
    {
        $gradId = (int) $gradId;
        $temperatura = (float) $temperatura;

        $sql = "INSERT INTO temperature_zraka (grad_id, temperatura, datum_vrijeme)
                VALUES ($gradId, $temperatura, '$datumVrijeme')";

        return $this->db->query($sql);
    }
}