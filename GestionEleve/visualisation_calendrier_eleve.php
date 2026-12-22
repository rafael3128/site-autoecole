<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>Planning de l'élève</title>
    <link rel="stylesheet" href="../css/standard.css">
  </head>
  <body>
    <div id="container">
      <div id="center">
        <h1>Liste des élèves de l'autoécole</h1>

        <?php
          // Var de connection
          require_once __DIR__ . '/../config/database.php';

          $query = "SELECT * FROM eleves";
          $result = mysqli_query($connect,$query);

          if (!$result) {
            echo "<br>Erreur: ".mysqli_error($connect);
          }

          //Affichage de tous les élèves
          while($row = mysqli_fetch_array($result, MYSQL_NUM)) {
            echo '<br>';
            echo "<form action='visualiser_calendrier_eleve.php' method='post'>";
            echo "<input type='hidden' name='ideleve' value = '$row[0]'>";
            echo "<input type='submit' value = '$row[3] $row[2]'>";
            echo "</form>";
            echo '<br>';
          }

         ?>
      </div>
    </div>
  </body>
</html>
