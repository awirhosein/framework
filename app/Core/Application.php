<?php

namespace App\Core;

class Application
{
    public static string $ROOT_DIR;
    public static Application $app;
    public Router $router;
    public Request $request;
    public Response $response;
    public Database $database;

    public function __construct(string $rootDir)
    {
        self::$ROOT_DIR = $rootDir;
        self::$app = $this;

        $this->request = new Request();
        $this->response = new Response();
        $this->router = new Router();
        $this->database = new Database();
    }

    public function run()
    {
        echo $this->router->resolve();
    }
}