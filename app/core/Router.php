<?php

class Router
{
    private array $routes = [
        ['GET', '#^$#', 'DashboardController', 'index'],
        ['GET', '#^login$#', 'AuthController', 'login'],
        ['POST', '#^auth/authenticate$#', 'AuthController', 'authenticate'],
        ['POST', '#^logout$#', 'AuthController', 'logout'],

        ['GET', '#^dashboard$#', 'DashboardController', 'index'],
        ['GET', '#^calendario$#', 'EventController', 'index'],
        ['GET', '#^criar-poste$#', 'PostCreatorController', 'index'],
        ['GET', '#^page_adm/(\d+)$#', 'PageController', 'admin'],

        ['POST', '#^page/create$#', 'PageController', 'create'],
        ['POST', '#^page/update/(\d+)$#', 'PageController', 'update'],
        ['POST', '#^page/delete/(\d+)$#', 'PageController', 'delete'],
        ['POST', '#^page/clickButton/(\d+)$#', 'PageController', 'clickButton'],
        ['POST', '#^page/clickWhatsapp/(\d+)$#', 'PageController', 'clickWhatsapp'],
        ['GET', '#^page/(\d+)$#', 'PageController', 'show'],

        ['POST', '#^promotion/create$#', 'PromotionController', 'create'],
        ['POST', '#^promotion/update$#', 'PromotionController', 'update'],
        ['POST', '#^promotion/delete/(\d+)$#', 'PromotionController', 'delete'],
        ['POST', '#^eventos/create$#', 'EventController', 'create'],
        ['POST', '#^eventos/update/(\d+)$#', 'EventController', 'update'],
        ['POST', '#^eventos/delete/(\d+)$#', 'EventController', 'delete'],
        ['POST', '#^postes/fundo/create$#', 'PostCreatorController', 'createBackground'],
        ['POST', '#^postes/produto/create$#', 'PostCreatorController', 'createProduct'],
    ];

    public function run()
    {
        $path = trim((string) ($_GET['url'] ?? ''), '/');
        $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

        $pathMatchedWithWrongMethod = false;

        foreach ($this->routes as [$allowedMethod, $pattern, $controller, $controllerMethod]) {
            if (!preg_match($pattern, $path, $matches)) {
                continue;
            }

            if ($method !== $allowedMethod) {
                $pathMatchedWithWrongMethod = true;
                continue;
            }

            $this->dispatch($controller, $controllerMethod, array_slice($matches, 1));
            return;
        }

        if ($pathMatchedWithWrongMethod) {
            http_response_code(405);
            echo 'Metodo nao permitido.';
            return;
        }

        http_response_code(404);
        echo 'Pagina nao encontrada.';
    }

    private function dispatch(string $controller, string $method, array $params): void
    {
        $controllerFile = __DIR__ . '/../controllers/' . $controller . '.php';
        if (!file_exists($controllerFile)) {
            http_response_code(500);
            echo 'Erro interno.';
            return;
        }

        require_once $controllerFile;
        $controllerObject = new $controller();

        if (!method_exists($controllerObject, $method)) {
            http_response_code(500);
            echo 'Erro interno.';
            return;
        }

        $controllerObject->$method(...$params);
    }
}
