<?php
$dbPassword = "INSERER ICI LE MDP";
$db = new mysqli(sql.free.fr, INSERER IDENTIFIANT FREE, $dbPassword, INSERER IDENTIFIANT FREE);
$sql = "SELECT * FROM chat ORDER BY id DESC";
$result = $db->query($sql);

// Check query results
if ($result->num_rows > 0) {
  $messages = array();
  while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
  }

  echo json_encode(array('messages' => $messages));
} else {
  echo json_encode(array('error' => 'No messages found'));
}
$db->close();
?>
