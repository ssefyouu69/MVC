<?php


/**
 * Les différentes routes de l'application Web
 */

const DIR = "tp/MVC";

$routes = 
    [   '/' =>
            ['controller' => 'ProduitController',
            'action' => 'index'
            ],
        '/produit' => 
            [
                'controller' => 'ProduitController',
                'action' => 'index'
            ],
        '/produit/create' => 
            [
                'controller' => 'ProduitController',
                'action' => 'create'
            ],
        '/produit/edit' =>
            [
                'controller' => 'ProduitController',
                'action' => 'edit'
            ],
        '/addProduit' =>
            [
                'controller' => 'ProduitController',
                'action' => 'add'
            ],
        '/produit/del' =>
            [
                'controller' => 'ProduitController',
                'action' => 'delete'
            ],
        '/produit/render' => 
            [
                'controller' => 'ProduitController',
                'action' => 'render'
            ]
    ];



?>