1. Créer la connexion à la base de données
Crée une classe (ex : Database)
Utilise PDO pour te connecter à MySQL
Stocke la connexion dans une propriété accessible

-> Fourni

2. Créer une classe modèle (ex : User, Produit, etc.)
Définis les propriétés (id, nom, email…)
Ajoute les méthodes CRUD :
create() → insérer
read() → lire
update() → modifier
delete() → supprimer



3. Créer les pages d’interaction (ou contrôleur)
Formulaire pour ajouter/modifier
Page pour afficher la liste
Boutons pour supprimer/modifier

👉 Objectif : relier l’interface utilisateur au code PHP