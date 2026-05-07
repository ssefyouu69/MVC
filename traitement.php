<?php
function recupParams(string $s): array{
    $cheminBrut = explode('/',$s);
    $param = end($cheminBrut);
    $paramArray = explode('&',$param);

    $resultat = array();
    foreach ($paramArray as $param){
        $tmp = explode('=', $param);
        $resultat[$tmp[0]]=$tmp[1];
    
    }
    return $resultat;
}


function recupChemin(string $s): String {
    $cheminBrut = explode('/',$s);
    if (preg_match('=',end($cheminBrut))){
        unset($cheminBrut[count($cheminBrut) - 1]);
    }
    $chemin = implode ('/',$cheminBrut);

    return $chemin;
}
