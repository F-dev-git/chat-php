<?php
header('Location: index2.html');
$dbPassword = "INSERER ICI LE MDP";
$db = new mysqli(sql.free.fr, INSERER IDENTIFIANT FREE, $dbPassword, INSERER IDENTIFIANT FREE);
    $user= $_POST['user'];
    $message = $_POST['message'];
    $sql = "INSERT INTO chat (utilisateur_id, message) VALUES (?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->bind_param('ss', $user, $message);
    $stmt->execute();
$db->close();
?>
