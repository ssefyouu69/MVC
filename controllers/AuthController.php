<?php

require_once './views/AuthView.php';

class AuthController{
    private AuthView $aView;
    private AuthModel $aModel;
    public function __construct($aModel){
        $this->aModel=$aModel;        
    }

    public function index(){
        $this->aView = new AuthView();
        $this->aView->afficher();
    }



}