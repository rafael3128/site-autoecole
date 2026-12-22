<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8" http-equiv="content-type">
    <title>Supprimer une séance</title>
    <link rel="stylesheet" href="../css/standard.css">
  </head>
  <body>
    <div id="container">
      <div id="center">
        <h1>Supprimer une séance</h1>

        <?php
          // Var de connection
          require_once __DIR__ . '/../config/database.php';

          // Récup la date
          date_default_timezone_set('Europe/Paris');
          $dateAjd = date("Y\-m\-d");

          // Récup des séances (On récupère aussi les infos de thèmes afin d'avoir le nom)
          $query = "SELECT * FROM seances INNER JOIN themes ON seances.idtheme = themes.idtheme WHERE seances.DateSeance >'".$dateAjd."'";
          $result = mysqli_query($connect, $query);

          if (!$result) {
            echo "<br>Erreur: ".mysqli_error($connect);
          }

          //Affichage de toutes les séances
          while($row = mysqli_fetch_array($result, MYSQL_NUM)) {
            echo '<br>';
            echo '<form action="supprimer_seance.php" method="post" >';
            echo "<input type='submit' name='dateSeance' value='Séance du ".$row[1].", le thème est : ".$row[5]."' >";
            echo "<input type='hidden' name='idseance' value='".$row[0]."'>";
            echo '</form>';
            echo '<br>';
          }

          // Fermeture de connexion
          mysqli_close($connect);
       ?>
      </div>
    </div>
  </body>
</html>
