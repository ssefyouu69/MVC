<?php

class URLParser{
    private String $url;

    /**
     * Le constructeur de la classe URLParser prend une chaîne 
     * de caractères représentant une URL en paramètre et 
     * l'assigne à la propriété $url de l'objet.
     * 
     * @param string $url L'URL à parser
     * 
     */
    public function __construct($url){
        $this->url = $url;
    }

    /**
     * 
     */
    public function parseURL(): array{
        $this->url = str_replace(BASE_URL, '', $this->url); 
        $this->url = str_replace("?", "/", $this->url);


        $resultat = array();
        $resultat['chemin'] = $this->recupChemin();
        $resultat['params'] = $this->recupParams();

        return $resultat;
    }

    /**
     * Cette méthode prend une chaîne de caractères représentant 
     * une URL et retourne un tableau associatif
     * contenant les paramètres de l'URL. 
     * Si l'URL ne contient pas de paramètres, elle retourne un tableau vide.
     * 
     * @return array Un tableau associatif des paramètres de l'URL
     */
    public function recupParams(): array{
        // On découpe la chaîne de caractères en utilisant le '/' comme séparateur
        $cheminBrut = explode('/', $this->url);
        $size = count($cheminBrut);
        $param = $cheminBrut[$size-1];
        // Si le dernier élément du chemin contient un '=', 
        // alors c'est un paramètre
        if (!empty($param) && str_contains($cheminBrut[$size-1], '=')){
            $paramArray = explode('&',$param);
            $resultat = array();
            // On parcourt les paramètres et on les stocke 
            // dans un tableau associatif
            foreach ($paramArray as $param){
                $tmp = explode('=',$param);  // $tmp[0] = 'id', $tmp[1] = 5
                $resultat[$tmp[0]]=$tmp[1];  // $resultat['id'] = 5
            }

            return $resultat;
        }

        return array();
    }

    /**
     * Cette méthode prend une chaîne de caractères représentant une URL
     * et retourne la partie de l'URL qui correspond au chemin,
     * c'est-à-dire la partie de l'URL avant les paramètres.
     * 
     * @return string La partie de l'URL correspondant au chemin
     */
    public function recupChemin(): String{
        $cheminBrut = explode('/', $this->url);
        $size = count($cheminBrut);
        if (str_contains($cheminBrut[$size-1], '=')){
            unset($cheminBrut[$size - 1]);
        }
        $chemin = implode('/',$cheminBrut);
        
        return $chemin;
    }
}

