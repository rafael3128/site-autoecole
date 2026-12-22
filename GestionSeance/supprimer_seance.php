<meta http-equiv="refresh" content="0;URL=../accueil.html">

<?php

  // Var de connection
  require_once __DIR__ . '/../config/database.php';

  $idseance = $_POST['idseance'];

  $query = "DELETE FROM seances WHERE idseance=$idseance";
  $result = mysqli_query($connect, $query);

  if (!$result) {
    echo "<br>Erreur SQL: ".mysqli_error($connect);
  }

  // Vérifie si la ligne a bien été delete (result contient le row supprimer)
  if(empty($result)) echo "<script> alert('Erreur dans la suppression de la séance') </script>";
  else echo "<script> alert('La séance a bien été supprimée') </script>";

  // Fermeture de connexion
  mysqli_close($connect);

?>
