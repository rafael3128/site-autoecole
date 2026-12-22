<meta http-equiv="refresh" content="0;URL=../accueil.html">

<?php

  // Récup la date
  date_default_timezone_set('Europe/Paris');
  $date = date("Y\-m\-d");

  // Var de connexion pour DB
  require_once __DIR__ . '/../config/database.php';


  // Création d'une requête en fonction de tous les champs
  $query='INSERT INTO eleves VALUES'.' (NULL';
  foreach($_POST as $key => $value) {
    $value = str_replace(array(':', '-', '/', '*', '<','>','\ ', ';','"',"'" ), '', $value);
    $query .= ' , '."'$value'";
  }
  $query .= ",'$date')";

  // Vérification si les champs sont bien remplis
  if(empty($_POST['nom']) || empty($_POST['prenom']) || is_numeric($_POST['nom']) || is_numeric($_POST['prenom']) || is_numeric($_POST['email'])) {
    print('<script type="text/javascript"> alert("Tu n\'as pas tout rempli ou pas le bon format !"); </script>');
  } else {
    $result = mysqli_query($connect, $query);
    print('<script type="text/javascript"> alert("L\'élève a bien été ajouté !"); </script>');
    if (!$result) {
      echo "<br>Erreur: ".mysqli_error($connect);
    }
  }

  // Fermeture de connexion
  mysqli_close($connect);

?>
