<?php

class MeteoDohvat
{
    private $url;

    public function __construct()
    {
        $this->url = 'https://vrijeme.hr/hrvatska_n.xml';
    }

    public function dohvatiTemperature()
    {
        $xml = simplexml_load_file($this->url);

        if (!$xml) {
            return false;
        }

        $podaci = [];

        foreach ($xml->Grad as $grad) {
            $naziv = trim((string) $grad->GradIme);
            $temperatura = trim((string) $grad->Podatci->Temp);

            if ($naziv != '' && $temperatura != '') {
                $podaci[] = [
                    'naziv' => $naziv,
                    'temperatura' => $temperatura
                ];
            }
        }

        return $podaci;
    }

    public function dohvatiTemperatureMora()
    {
        $url = 'https://vrijeme.hr/more_n.xml';

        $xml = simplexml_load_file($url);

        if (!$xml) {
            return false;
        }

        $podaci = [];

        foreach ($xml->Podatci as $red) {
            $lokacija = trim((string) $red->Postaja);

            if ($lokacija == '' || $lokacija == 'Postaja \ Termin mjerenja') {
                continue;
            }

            $temperatura = null;

            foreach ($red->Termin as $termin) {
                $vrijednost = trim((string) $termin);

                if ($vrijednost != '') {
                    $temperatura = $vrijednost;
                    break;
                }
            }

            if ($temperatura !== null) {
                $podaci[] = [
                    'lokacija' => $lokacija,
                    'temperatura' => $temperatura
                ];
            }
        }

        return $podaci;
    }

    public function dohvatiUpozorenja()
    {
        $url = 'https://meteo.hr/upozorenja/cap_hr_today.xml';

        $xml = simplexml_load_file($url);

        if (!$xml) {
            return false;
        }

        $ns = 'urn:oasis:names:tc:emergency:cap:1.2';
        $cap = $xml->children($ns);

        $upozorenja = [];

        foreach ($cap->info as $info) {
            $infoData = $info->children($ns);

            $jezik = trim((string) $infoData->language);

            if ($jezik != 'hr') {
                continue;
            }

            $dogadjaj = trim((string) $infoData->event);
            $opis = trim((string) $infoData->description);

            $podrucje = '';

            if (isset($infoData->area)) {
                $areaData = $infoData->area->children($ns);
                $podrucje = trim((string) $areaData->areaDesc);
            }

            if ($podrucje != '' && $dogadjaj != '' && $opis != '') {
                $upozorenja[] = [
                    'podrucje' => $podrucje,
                    'dogadjaj' => $dogadjaj,
                    'opis' => $opis
                ];
            }
        }

        return $upozorenja;
    }
}