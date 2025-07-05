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
        try {
            echo $this->router->resolve();
        } catch (\Exception $e) {
            // show error page
            if (in_array($e->getCode(), [401, 404])) {
                echo $this->router->renderView('errors/' . $e->getCode());
                return;
            }

            throw $e;
        }
    }
}