<?php

class GradController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function handle($request)
    {
        $metoda = $request->getMetoda();
        $id = $request->getId();

        header('Content-Type: application/json; charset=utf-8');

        if ($metoda == 'GET') {
            $this->get($id);
        } elseif ($metoda == 'POST') {
            if ($this->jeAutoriziran($request)) {
                $this->post($request);
            } else {
                echo json_encode(['poruka' => 'Niste autorizirani'], JSON_UNESCAPED_UNICODE);
            }
        } elseif ($metoda == 'PUT') {
            if ($this->jeAutoriziran($request)) {
                $this->put($request, $id);
            } else {
                echo json_encode(['poruka' => 'Niste autorizirani'], JSON_UNESCAPED_UNICODE);
            }
        } elseif ($metoda == 'DELETE') {
            if ($this->jeAutoriziran($request)) {
                $this->delete($id);
            } else {
                echo json_encode(['poruka' => 'Niste autorizirani'], JSON_UNESCAPED_UNICODE);
            }
        }
    }

    private function get($id)
    {
        $gradModel = new Grad($this->db);

        if ($id == null) {
            $gradovi = $gradModel->dohvatiSve();
            echo json_encode($gradovi, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        } else {
            $grad = $gradModel->dohvatiPoId($id);

            if ($grad) {
                echo json_encode($grad, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'poruka' => 'Grad nije pronađen'
                ], JSON_UNESCAPED_UNICODE);
            }
        }
    }

    private function post($request)
    {
        $podaci = $request->getBody();

        if (!isset($podaci['naziv'])) {
            echo json_encode([
                'poruka' => 'Naziv grada je obavezan'
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $naziv = $podaci['naziv'];

        if (isset($podaci['morska_postaja'])) {
            $morskaPostaja = $podaci['morska_postaja'];
        } else {
            $morskaPostaja = '';
        }

        if (isset($podaci['regija_upozorenja'])) {
            $regijaUpozorenja = $podaci['regija_upozorenja'];
        } else {
            $regijaUpozorenja = '';
        }

        if (isset($podaci['aktivan'])) {
            $aktivan = $podaci['aktivan'];
        } else {
            $aktivan = 1;
        }

        $gradModel = new Grad($this->db);
        $noviId = $gradModel->dodaj($naziv, $morskaPostaja, $regijaUpozorenja, $aktivan);

        if ($noviId) {
            echo json_encode([
                'poruka' => 'Grad je dodan',
                'id' => $noviId
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode([
                'poruka' => 'Greška kod dodavanja grada'
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    private function put($request, $id)
    {
        if ($id == null) {
            echo json_encode([
                'poruka' => 'ID grada je obavezan'
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $podaci = $request->getBody();

        if (!isset($podaci['naziv'])) {
            echo json_encode([
                'poruka' => 'Naziv grada je obavezan'
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $naziv = $podaci['naziv'];

        if (isset($podaci['morska_postaja'])) {
            $morskaPostaja = $podaci['morska_postaja'];
        } else {
            $morskaPostaja = '';
        }

        if (isset($podaci['regija_upozorenja'])) {
            $regijaUpozorenja = $podaci['regija_upozorenja'];
        } else {
            $regijaUpozorenja = '';
        }

        if (isset($podaci['aktivan'])) {
            $aktivan = $podaci['aktivan'];
        } else {
            $aktivan = 1;
        }

        $gradModel = new Grad($this->db);

        $postojeciGrad = $gradModel->dohvatiPoId($id);

        if (!$postojeciGrad) {
            echo json_encode([
                'poruka' => 'Grad nije pronađen'
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $uspjeh = $gradModel->azuriraj($id, $naziv, $morskaPostaja, $regijaUpozorenja, $aktivan);

        if ($uspjeh) {
            echo json_encode([
                'poruka' => 'Grad je ažuriran'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode([
                'poruka' => 'Greška kod ažuriranja grada'
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    private function delete($id)
    {
        if ($id == null) {
            echo json_encode([
                'poruka' => 'ID grada je obavezan'
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $gradModel = new Grad($this->db);

        $postojeciGrad = $gradModel->dohvatiPoId($id);

        if (!$postojeciGrad) {
            echo json_encode([
                'poruka' => 'Grad nije pronađen'
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $uspjeh = $gradModel->obrisi($id);

        if ($uspjeh) {
            echo json_encode([
                'poruka' => 'Grad je obrisan'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode([
                'poruka' => 'Greška kod brisanja grada'
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    private function jeAutoriziran($request)
    {
        $options = require __DIR__ . '/../options.inc.php';

        if ($request->getToken() == $options['token']) {
            return true;
        }

        return false;
    }
}