<?php

class FakeGrad
{
    public function dohvatiSve()
    {
        return [
            [
                'id' => 1,
                'naziv' => 'Split-Marjan',
                'morska_postaja' => 'Split',
                'regija_upozorenja' => 'Splitska regija',
                'aktivan' => 1
            ],
            [
                'id' => 2,
                'naziv' => 'Rijeka',
                'morska_postaja' => 'Opatija',
                'regija_upozorenja' => 'Riječka regija',
                'aktivan' => 1
            ]
        ];
    }
}

echo "Pokretanje fake testa za Grad model...\n";

$gradModel = new FakeGrad();
$gradovi = $gradModel->dohvatiSve();

if (count($gradovi) == 2) {
    echo "FAKE TEST PROSAO: Fake model vraca dva grada.\n";
} else {
    echo "FAKE TEST NIJE PROSAO: Fake model ne vraca ocekivani broj gradova.\n";
}