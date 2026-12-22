<meta http-equiv="refresh" content="0;URL=../accueil.html">

<?php

  // Var de connexion pour DB
  require_once __DIR__ . '/../config/database.php';

  $idseance = $_POST['idseance'];
  $ideleve = $_POST['ideleve'];

  // Requête
  $query = "SELECT * FROM inscription WHERE ideleve = $ideleve AND idseance = $idseance";
  $result = mysqli_query($connect, $query);
  $row = mysqli_fetch_row($result);

  // Vérification
  if(!empty($row)) {
    $query = "DELETE FROM inscription WHERE idseance = $idseance AND ideleve = $ideleve";
		mysqli_query($connect, $query);
		print('<script type="text/javascript"> alert("L\'élève a bien été desinscrit ! "); </script>');
  } else echo '<script type="text/javascript"> alert("L\'élève n\'était pas inscrit"); </script>'

 ?>
