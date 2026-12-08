<?php

class AppCore
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function run()
    {
        $request = new RequestHandler();
        $resurs = $request->getResurs();

        $rute = require __DIR__ . '/routes.inc.php';

        if (isset($rute[$resurs])) {
            $controllerName = $rute[$resurs]['controller'];
            $methodName = $rute[$resurs]['method'];
            $trebaRequest = $rute[$resurs]['request'];

            $controller = new $controllerName($this->db);

            if ($trebaRequest) {
                $controller->$methodName($request);
            } else {
                $controller->$methodName();
            }

            return;
        }

        $stranica = new IndexPage($this->db);
        $stranica->show();
    }
}