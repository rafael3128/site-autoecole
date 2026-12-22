<meta http-equiv="refresh" content="0;URL=../accueil.html">

<?php

  // Var de connection
  require_once __DIR__ . '/../config/database.php';

  // Récup la date
  date_default_timezone_set('Europe/Paris');
  $dateAjd = date("Y\-m\-d");

  $date = $_POST['date'];
  $idtheme = $_POST['theme'];

  $query = "SELECT * FROM seances WHERE DateSeance = '$date' and idtheme = '$idtheme'";
  $verif = mysqli_query($connect, $query);

  //Vérification que il n'existe pas une séance avec le même thème le même jour
  if (!empty(mysqli_fetch_array($verif))) {
  	print('<script type="text/javascript"> alert("Vous ne pouvez pas créer 2 séances avec le même thème pour la même journée !"); </script>');
  } else {
    //Vérification que la date ne soit pas déja passée
  	if ($date < $dateAjd) {
  	  print('<script type="text/javascript"> alert("Vous ne pouvez pas créer une seance avec une date passée !"); </script>');
  	} else {

      // Création d'une requête en fonction de tous les champs
      $query='INSERT INTO seances VALUES'.' (NULL';
      foreach($_POST as $key => $value) {
        $value = str_replace(array(':', '-', '/', '*', '<','>','\ ', ';','"',"'" ), '', $value);
        $query .= ' , '."'$value'";
      }
      $query .= ")";

  	  $result = mysqli_query($connect, $query);
      if (!$result) {
        echo "<br>Erreur: ".mysqli_error($connect);
      } else echo "<script> alert('La séance a bien été ajouté') </script>";
  	}
  }

  mysqli_close($connect);

?>
