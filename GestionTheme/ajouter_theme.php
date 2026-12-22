<meta http-equiv="refresh" content="0;URL=../accueil.html">

<?php

  // Var de connection
  require_once __DIR__ . '/../config/database.php';

  $nom = $_POST['nom'];
  $supprime = $_POST['supprime'];
  if($supprime != 0 || $supprime != 1) $supprime = 0;

  // Vérifie si c'est le bon format
  if(!is_numeric($nom) && !is_numeric($_POST['descriptif'])) {

    $query= "SELECT * FROM themes WHERE nom='$nom'";
    $result = mysqli_query($connect, $query);

    // Vérifie si le thème existe déjà, ajoute ou modifie en fonction
    if(mysqli_num_rows($result) == 0) {
      // Création d'une requête en fonction de tous les champs
      $query='INSERT INTO themes VALUES'.' (NULL';
      foreach($_POST as $key => $value) {
        $value = str_replace(array(':', '-', '/', '*', '<','>','\ ', ';','"',"'" ), '', $value);
        $query .= ' , '."'$value'";
      }
      $query .= ")";
      $add = true;
    } else {
      $query="UPDATE themes SET supprime = $supprime WHERE nom='$nom'";
      $add = false;
    }

    $result = mysqli_query($connect, $query);

    if (!$result) {
      echo "<br>Erreur: ".mysqli_error($connect);
    }

    if($add) echo "<script> alert('Le thème a bien été ajouté !') </script>";
    else echo "<script> alert('Le thème a bien été modifié !') </script>";
  } else echo "<script> alert('Données pas dans le bon format !') </script>";

 ?>
