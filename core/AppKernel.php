<?php

require_once './config/config.php';
require_once './config/routes.php';

require_once './utilitaire/URLParser.php';
require_once './core/ControllerDispatcher.php';
require_once './middleware/AuthMiddleware.php';
require_once './controllers/AuthController.php';
require_once './controllers/ProduitController.php';
require_once './models/AuthModel.php';
require_once './models/ProduitModel.php';

class AppKernel{
    private $route;

    public function __construct($route){
        $this->route = $route;
    }

    public function handle($request){
        $bd = DatabaseConnection::connect();
        $controllerName = $route['controller'];
        $modelName = str_replace('Controller', 'Model', $controllerName);
        $model = new $modelName($bd);
        $controller = new $controllerName($model);

        $dispatcher = new ControllerDispatcher($controller, $route['action']);
        $pipeline = new AuthMiddleware($dispatcher);
    
        $pipeline->handle($params);
    }
}