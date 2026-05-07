<?php

class AuthView{
    public function __construct(){

    }

    public function afficher(){
        $html =
        "<html>
            <head>
                <title>Produits</title>
            </head>
            <body>
                <form>
                    <input type='submit' value='CONNEXION'>
                </form>
            </body>
        </html>";

        echo $html;
    }
}