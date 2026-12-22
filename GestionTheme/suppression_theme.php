<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8" http-equiv="content-type">
    <title>Supprimer un theme</title>
    <link rel="stylesheet" href="../css/standard.css">
  </head>
  <body>

    <div id="container">
      <div id="center">
        <h1>Supprimer un thème</h1>

        <?php
          // Var de connection
          require_once __DIR__ . '/../config/database.php';

          // Récup la date
          date_default_timezone_set('Europe/Paris');
          $dateAjd = date("Y\-m\-d");

          // Récup des séances (On récupère aussi les infos de thèmes afin d'avoir le nom)
          $query = "SELECT * FROM themes WHERE supprime = 0";
          $result = mysqli_query($connect, $query);

          if (!$result) {
            echo "<br>Erreur: ".mysqli_error($connect);
          }

          while($row = mysqli_fetch_array($result, MYSQL_NUM)) {
            echo '<br>';
            echo '<form action="supprimer_theme.php" method="post" >';
            echo "<input type='submit' name='theme' value='Supprimer le thème: ".$row[1].", description: ".$row[2]."' >";
            echo "<input type='hidden' name='idtheme' value='".$row[0]."'>";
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
