<meta http-equiv="refresh" content="0;URL=../accueil.html">

<?php
  // Var de connection
  require_once __DIR__ . '/../config/database.php';

  $idseance = $_POST['idseance'];


  //Récupération pour chaque élève et update de la note
  foreach ($_POST as $key => $value) {
    if (is_numeric($key)) {
      $query = "UPDATE inscription SET note=$value WHERE ideleve = $key AND idseance = $idseance";
      $result = mysqli_query($connect,$query);
    }
  }

  if (!$result) {
    echo "<br>Erreur: ".mysqli_error($connect);
  } else echo "<script> alert('La séance a bien été noté !') </script>";

?>
