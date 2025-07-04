<?php

namespace App\Core;

class Application
{
    public static string $basePath;
    public static Application $app;
    public Router $router;
    public Request $request;
    public Response $response;
    public Database $database;
    public Session $session;

    public function __construct(string $basePath)
    {
        self::$basePath = $basePath;
        self::$app = $this;

        $this->request = new Request();
        $this->response = new Response();
        $this->router = new Router();
        $this->database = new Database();
        $this->session = new Session();
    }

    public function run()
    {
        echo $this->router->resolve();
    }
}