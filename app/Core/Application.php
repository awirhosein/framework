<?php

namespace App\Core;

class Application
{
    /**
     * Singleton reference to the application instance.
     */
    public static Application $app;

    // Application root path
    public string $basePath;

    public Database $database;
    public Session $session;
    public Request $request;
    public Router $router;
    public Response $response;
    public Auth $auth;
    public View $view;

    public function __construct(string $basePath)
    {
        self::$app = $this;
        $this->basePath = $basePath;

        $this->initializeCoreServices();
    }

    /**
     * Instantiates and assigns all core service classes.
     */
    protected function initializeCoreServices(): void
    {
        $this->database = new Database();
        $this->session = new Session();
        $this->request = new Request();
        $this->router = new Router();
        $this->response = new Response();
        $this->auth = new Auth();
        $this->view = new View();
    }

    /**
     * Handles incoming request and outputs the response.
     */
    public function run(): void
    {
        try {
            echo $this->router->resolve();
        } catch (\Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Handles exceptions during routing.
     * Shows error pages for known codes, otherwise rethrows.
     */
    protected function handleException(\Exception $e): void
    {
        $code = $e->getCode();

        // Show error page if defined, otherwise throw the error
        if (in_array($code, [401, 404])) {
            echo view("errors/$code");
            return;
        }

        throw $e;
    }
}