<?php

class Grad
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function dohvatiSve()
    {
        $sql = "SELECT * FROM gradovi ORDER BY naziv ASC";
        $rezultat = $this->db->query($sql);

        $gradovi = [];

        if ($rezultat) {
            while ($red = $rezultat->fetch_assoc()) {
                $gradovi[] = $red;
            }
        }

        return $gradovi;
    }

    public function dohvatiPoId($id)
    {
        $id = (int) $id;

        $sql = "SELECT * FROM gradovi WHERE id = $id";
        $rezultat = $this->db->query($sql);

        if ($rezultat && $rezultat->num_rows > 0) {
            return $rezultat->fetch_assoc();
        }

        return null;
    }

    public function dodaj($naziv, $morskaPostaja, $regijaUpozorenja, $aktivan)
    {
        $naziv = $this->db->real_escape_string($naziv);
        $morskaPostaja = $this->db->real_escape_string($morskaPostaja);
        $regijaUpozorenja = $this->db->real_escape_string($regijaUpozorenja);
        $aktivan = (int) $aktivan;

        $sql = "INSERT INTO gradovi (naziv, morska_postaja, regija_upozorenja, aktivan)
                VALUES ('$naziv', '$morskaPostaja', '$regijaUpozorenja', $aktivan)";

        if ($this->db->query($sql)) {
            return $this->db->insert_id;
        }

        return false;
    }

    public function azuriraj($id, $naziv, $morskaPostaja, $regijaUpozorenja, $aktivan)
    {
        $id = (int) $id;
        $naziv = $this->db->real_escape_string($naziv);
        $morskaPostaja = $this->db->real_escape_string($morskaPostaja);
        $regijaUpozorenja = $this->db->real_escape_string($regijaUpozorenja);
        $aktivan = (int) $aktivan;

        $sql = "UPDATE gradovi
                SET naziv = '$naziv',
                    morska_postaja = '$morskaPostaja',
                    regija_upozorenja = '$regijaUpozorenja',
                    aktivan = $aktivan
                WHERE id = $id";

        return $this->db->query($sql);
    }

    public function obrisi($id)
    {
        $id = (int) $id;

        $sqlTemperature = "DELETE FROM temperature_zraka WHERE grad_id = $id";
        $this->db->query($sqlTemperature);

        $sqlGrad = "DELETE FROM gradovi WHERE id = $id";

        return $this->db->query($sqlGrad);
    }
    
    public function dohvatiPoNazivu($naziv)
    {
        $naziv = $this->db->real_escape_string($naziv);

        $sql = "SELECT * FROM gradovi 
                WHERE naziv = '$naziv' 
                AND aktivan = 1";

        $rezultat = $this->db->query($sql);

        if ($rezultat && $rezultat->num_rows > 0) {
            return $rezultat->fetch_assoc();
        }

        return null;
    }

    public function dohvatiMorskePostaje()
    {
        $sql = "SELECT morska_postaja 
                FROM gradovi 
                WHERE aktivan = 1 
                AND morska_postaja IS NOT NULL 
                AND morska_postaja != ''";

        $rezultat = $this->db->query($sql);

        $postaje = [];

        if ($rezultat) {
            while ($red = $rezultat->fetch_assoc()) {
                $postaje[] = $red['morska_postaja'];
            }
        }

        return $postaje;
    }

    public function dohvatiRegijeUpozorenja()
    {
        $sql = "SELECT DISTINCT regija_upozorenja
                FROM gradovi
                WHERE aktivan = 1
                AND regija_upozorenja IS NOT NULL
                AND regija_upozorenja != ''";

        $rezultat = $this->db->query($sql);

        $regije = [];

        if ($rezultat) {
            while ($red = $rezultat->fetch_assoc()) {
                $regije[] = $red['regija_upozorenja'];
            }
        }

        return $regije;
    }
}