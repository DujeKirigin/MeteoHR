<?php

spl_autoload_register(function ($nazivKlase) {
    $mape = [
        __DIR__,
        __DIR__ . '/model',
        __DIR__ . '/view',
        __DIR__ . '/control',
        __DIR__ . '/util'
    ];

    foreach ($mape as $mapa) {
        $putanja = $mapa . '/' . $nazivKlase . '.class.php';

        if (file_exists($putanja)) {
            require_once $putanja;
            return;
        }
    }
});