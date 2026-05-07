<?php

class ControllerDispatcher{
    private $controller;
    private $action;

    /**
     * ControllerDispatcher constructor.
     * @param $controller 
     * @param $action
     * 
     * Permet de dispatcher le controller et l'action à exécuter
     */
    public function __construct($controller, $action){
        $this->controller = $controller;
        $this->action = $action;
    }

    /**
     * Permet d'exécuter l'action du controller avec les paramètres de la requête
     * @param array $request
     * @return mixed
     */
    public function handle(?array $request): mixed{
        /**
         * Vérifie si la méthode existe dans le controller, sinon lance une exception
         */
        if (!method_exists($this->controller, $this->action)) {
            throw new Exception("Action {$this->action} not found");
        }

        return $this->controller->{$this->action}($request);
    }
}

