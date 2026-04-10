C'est un petit chat PHP pour les pages perso free.
Attention, pour l'utiliser sur une page perso free, il faut migrer vers PHP 5.6 en ajoutant cette instruction à placer dans le .htaccess :
<IfDefine Free>
php56 1
</IfDefine>

Voici l'instruction SQL pour créer la table sur sql.free.fr :

CREATE TABLE chat (
  id INT PRIMARY KEY AUTO_INCREMENT,
  utilisateur_id TEXT NOT NULL,
  message TEXT NOT NULL,
  date_time TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP);

Il faut ensuite compléter le fichier chat.php et getMessages.php avec ses ID de connexion à la BDD
