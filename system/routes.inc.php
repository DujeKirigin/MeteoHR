<?php

return [
    'gradovi' => [
        'controller' => GradController::class,
        'method' => 'handle',
        'request' => true
    ],

    'temperature-zraka' => [
        'controller' => TemperaturaZrakaController::class,
        'method' => 'handle',
        'request' => true
    ],

    'trenutne-temperature' => [
        'controller' => TemperaturaZrakaController::class,
        'method' => 'handleTrenutne',
        'request' => false
    ],

    'temperature-mora' => [
        'controller' => TemperaturaMoraController::class,
        'method' => 'handle',
        'request' => false
    ],

    'upozorenja' => [
        'controller' => UpozorenjeController::class,
        'method' => 'handle',
        'request' => false
    ],

    'dohvati-podatke' => [
        'controller' => MeteoDohvatController::class,
        'method' => 'handle',
        'request' => false
    ]
];