<?php

require_once './config/routes.php';
require_once './controllers/ProduitController.php';
require_once './models/ProduitModel.php';
require_once './config/config.php';

// Récupération de l'URL
$url = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';

$url = str_replace('/php%20poo/php_poo', '', $url); 
// Supprimer le préfixe de l'URL



// Découpage de l'URL
$segments = explode('/', trim($url, '/'));


$routePath = '/' . $segments[0]; // ex: /produit

if (isset($segments[1])) {
    $routePath .= '/' . $segments[1]; // ex: /produit/render
}

// Paramètre (ex: id)
$param = $segments[2] ?? null;


$url = $routePath;

// Vérification de l'existence de la route correspondante
if (isset($routes[$url])) {
    $route = $routes[$url];
   
    // Recup Controleur
    $controllerName = $route['controller'];
    // Recup Modèle
    $bd = DatabaseConnection::connect();
    $modelName = str_replace('Controller', 'Model', $controllerName);

    //Instanciation
    $model = new $modelName($bd);
    $controller = new $controllerName($model);
 


    // Appel de la méthode correspondante
    $actionName = $route['action'];
    // Recherche éventuel paramètre
    if ($param){
        $controller->$actionName($param);
    }else{
        $controller->$actionName();
        echo $actionName;
    }

} else {
    // Route non trouvée
    header('HTTP/1.0 404 Not Found');
    echo 'Page not found';
}
?>

