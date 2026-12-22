<meta http-equiv="refresh" content="0;URL=../accueil.html">

<?php

  // Var de connection
  require_once __DIR__ . '/../config/database.php';

  $idtheme = $_POST['idtheme'];

  $query = "UPDATE themes SET supprime = 1 WHERE idtheme=$idtheme";
  $result = mysqli_query($connect, $query);

  if (!$result) {
    echo "<br>Erreur SQL: ".mysqli_error($connect);
  }

  // Vérifie si la ligne a bien été delete (result contient le row supprimer)

  $query = "SELECT * FROM themes WHERE idtheme=$idtheme AND supprime = 1";
  $result = mysqli_query($connect, $query);

  if (!$result) {
    echo "<br>Erreur SQL: ".mysqli_error($connect);
  }

  echo "<script> alert('Le thème a bien été supprimé dans l'affichage') </script>";

  // Fermeture de connexion
  mysqli_close($connect);

?>
