<?php

/***
 * Connexion à la BD
 * 
 */



define ($HOTE, "");
define ($BD, "");
define ($USER, "");
define ($PASS, "");

$bd = new PDO("mysql:dbname=".$BD.";host=".$HOTE.";",$USER, $PASSWORD)

?>