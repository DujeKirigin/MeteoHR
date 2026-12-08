<?php

class RequestHandler
{
    public function getMetoda()
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function getResurs()
    {
        $dijelovi = $this->getDijeloviPutanje();
        $pozicija = array_search('index.php', $dijelovi);

        if ($pozicija !== false && isset($dijelovi[$pozicija + 1])) {
            return $dijelovi[$pozicija + 1];
        }

        return null;
    }

    public function getId()
    {
        $dijelovi = $this->getDijeloviPutanje();
        $pozicija = array_search('index.php', $dijelovi);

        if ($pozicija !== false && isset($dijelovi[$pozicija + 2])) {
            return $dijelovi[$pozicija + 2];
        }

        return null;
    }

    public function getToken()
    {
        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            return $_SERVER['HTTP_AUTHORIZATION'];
        }

        $headers = getallheaders();

        if (isset($headers['Authorization'])) {
            return $headers['Authorization'];
        }

        if (isset($headers['authorization'])) {
            return $headers['authorization'];
        }

        return null;
    }

    private function getDijeloviPutanje()
    {
        $putanja = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        return explode('/', $putanja);
    }

    public function getBody()
    {
        $body = file_get_contents('php://input');

        if ($body == '') {
            return null;
        }

        return json_decode($body, true);
    }
}