<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>Desinscription de l'élève</title>
    <link rel="stylesheet" href="../css/standard.css">
  </head>
  <body>
    <div id="container">
      <div id="center">
        <h1>Desinscription d'un élève à une séance</h1>

        <form action="desinscrire_eleve.php" method="post" >

        <?php

          // Récup la date
          date_default_timezone_set('Europe/Paris');
          $date = date("Y\-m\-d");

          // Var de connexion pour DB
          require_once __DIR__ . '/../config/database.php';

          $query = "SELECT * FROM eleves";
          $result = mysqli_query($connect, $query);

          //Construction dynamique du formulaire de sélection de l'élève
          echo "Vous voulez ajouter l'élève: <select name='ideleve'>";
          while ($row = mysqli_fetch_array($result, MYSQL_NUM)) {
            echo "<option value ='$row[0]'>";
            echo $row[2].' '.$row[3];
            echo "</option>";
          }
          echo "</select> <br>";

          $query = "SELECT * FROM seances INNER JOIN themes on seances.idtheme = themes.idtheme WHERE DateSeance > '".$date."'";
          $result = mysqli_query($connect,$query);

          //Construction dynamique du formulaire de sélection de séance
          echo "Pour la séance: <select name='idseance'>";
          while ($row = mysqli_fetch_array($result, MYSQL_NUM)) {
            echo "<option value ='".$row[0]."'>";
            echo "Séance avec thème ".$row[5]." du ".$row[1];
            echo "</option>";
          }
          echo "</select>";
        ?>
        </br>
        <input type="submit" value="Valider" >
      </div>
    </div>
  </body>
</html>
