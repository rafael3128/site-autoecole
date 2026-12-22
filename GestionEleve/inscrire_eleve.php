<meta http-equiv="refresh" content="0;URL=../accueil.html">

<?php

  // Var de connexion pour DB
  require_once __DIR__ . '/../config/database.php';

  $idseance = $_POST['idseance'];
  $ideleve = $_POST['ideleve'];

  // Récupération du nombre d'inscrit
  $query = "SELECT count(*) FROM inscription WHERE idseance = $idseance";
  $result = mysqli_query($connect, $query);
  $row = mysqli_fetch_array($result);
  $nbInscrit = $row[0];

  //Récupération de l'effectif max
  $query = "SELECT * FROM seances WHERE idseance = $idseance";
  $result = mysqli_query($connect, $query);
  $row = mysqli_fetch_array($result);
  $effMax = $row[2];

  // Récupération si l'élève est déjà inscrit
  $query = "SELECT * FROM inscription WHERE ideleve = $ideleve AND idseance = $idseance";
  $result = mysqli_query($connect, $query);
  $row = mysqli_fetch_array($result);


  // On vérifie et on agis
  if(empty($row) && $nbInscrit < $effMax) {
    $query = "INSERT INTO inscription VALUES ($idseance, $ideleve, -1)";
		mysqli_query($connect, $query);
		print('<script type="text/javascript"> alert("L\'élève a bien été inscrit ! "); </script>');
  } else {
      if(!empty($row)) echo '<script type="text/javascript"> alert("L\'élève est déjà inscrit "); </script>';
      else echo '<script type="text/javascript"> alert("Tu ne peux pas inscrire plus que l\'effectif max ! "); </script>';
  }

 ?>
