<?php

namespace App\Core;

class Application
{
    public static Application $app;
    public Database $database;
    public Session $session;
    public Request $request;
    public Router $router;
    public Response $response;
    public Auth $auth;

    public function __construct(
        public string $basePath
    ) {
        self::$app = $this;

        $this->database = new Database();
        $this->session = new Session();
        $this->request = new Request();
        $this->router = new Router();
        $this->response = new Response();
        $this->auth = new Auth();
    }

    public function run()
    {
        echo $this->router->resolve();
    }
}