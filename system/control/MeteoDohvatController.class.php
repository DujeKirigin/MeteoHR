<?php

class MeteoDohvatController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function handle()
    {
        header('Content-Type: application/json; charset=utf-8');

        $meteo = new MeteoDohvat();

        $brojZrak = $this->spremiTemperatureZraka($meteo);
        $brojMore = $this->spremiTemperatureMora($meteo);
        $brojUpozorenja = $this->spremiUpozorenja($meteo);

        echo json_encode([
            'poruka' => 'Dohvat podataka je završen',
            'spremljeno_temperature_zraka' => $brojZrak,
            'spremljeno_temperature_mora' => $brojMore,
            'spremljeno_upozorenja' => $brojUpozorenja
        ], JSON_UNESCAPED_UNICODE);
    }

    private function spremiTemperatureZraka($meteo)
    {
        $podaci = $meteo->dohvatiTemperature();

        if ($podaci === false) {
            return 0;
        }

        $gradModel = new Grad($this->db);
        $temperaturaModel = new TemperaturaZraka($this->db);

        $brojSpremljenih = 0;
        $datumVrijeme = date('Y-m-d H:i:s');

        foreach ($podaci as $podatak) {
            $grad = $gradModel->dohvatiPoNazivu($podatak['naziv']);

            if ($grad) {
                $uspjeh = $temperaturaModel->dodaj(
                    $grad['id'],
                    $podatak['temperatura'],
                    $datumVrijeme
                );

                if ($uspjeh) {
                    $brojSpremljenih++;
                }
            }
        }

        return $brojSpremljenih;
    }

    private function spremiTemperatureMora($meteo)
    {
        $podaciMore = $meteo->dohvatiTemperatureMora();

        if ($podaciMore === false) {
            return 0;
        }

        $gradModel = new Grad($this->db);
        $dozvoljeneLokacije = $gradModel->dohvatiMorskePostaje();

        $moreModel = new TemperaturaMora($this->db);

        $brojSpremljenih = 0;
        $datumVrijeme = date('Y-m-d H:i:s');

        foreach ($podaciMore as $podatakMore) {
            if (!in_array($podatakMore['lokacija'], $dozvoljeneLokacije)) {
                continue;
            }

            $uspjeh = $moreModel->dodaj(
                $podatakMore['lokacija'],
                $podatakMore['temperatura'],
                $datumVrijeme
            );

            if ($uspjeh) {
                $brojSpremljenih++;
            }
        }

        return $brojSpremljenih;
    }

    private function spremiUpozorenja($meteo)
    {
        $podaciUpozorenja = $meteo->dohvatiUpozorenja();

        if ($podaciUpozorenja === false) {
            return 0;
        }

        $gradModel = new Grad($this->db);
        $dozvoljenaPodrucja = $gradModel->dohvatiRegijeUpozorenja();

        $upozorenjeModel = new Upozorenje($this->db);

        $upozorenjeModel->obrisiSve();

        $brojSpremljenih = 0;

        foreach ($podaciUpozorenja as $upozorenje) {
            if (!in_array($upozorenje['podrucje'], $dozvoljenaPodrucja)) {
                continue;
            }

            $uspjeh = $upozorenjeModel->dodaj(
                $upozorenje['podrucje'],
                $upozorenje['dogadjaj'],
                $upozorenje['opis']
            );

            if ($uspjeh) {
                $brojSpremljenih++;
            }
        }

        return $brojSpremljenih;
    }
}