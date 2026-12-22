<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>Consultation d'un élève</title>
    <link rel="stylesheet" href="../css/standard.css">
  </head>
  <body>
    <div id="container">
      <div id="center">

        <h1>Données de l'élève</h1>
        <?php
          // Var de connection
          require_once __DIR__ . '/../config/database.php';

          $ideleve = $_POST['ideleve'];

          $query = "SELECT * FROM eleves WHERE ideleve=$ideleve";
          $result = mysqli_query($connect,$query);

          if (!$result) {
            echo "<br>Erreur: ".mysqli_error($connect);
          }

          $row = mysqli_fetch_row($result);

          $query = "DESC nf92a044.eleves";
          $result = mysqli_query($connect,$query);


          //Affiche dynamique de toutes les colonnes à l'aide de DESC
          $i=0;
          while($rowColomns = mysqli_fetch_array($result, MYSQL_NUM)) {
            echo '<br> '.ucfirst($rowColomns[0]).': '.$row[$i];
            $i++;
          }

          // Bouton pour accéder au statistiques
          echo '<br>';
          echo "<form action='statistique_eleve.php' method='post'>";
          echo "<input type='hidden' name='ideleve' value=$row[0]>";
          echo "<input type='submit' value='Afficher les statistiques'>";
          echo "</form>";
          echo '<br>';

          // Bouton pour accéder au planning
          echo '<br>';
          echo "<form action='visualiser_calendrier_eleve.php' method='post'>";
          echo "<input type='hidden' name='ideleve' value=$row[0]>";
          echo "<input type='submit' value='Afficher le planning'>";
          echo "</form>";
          echo '<br>';

         ?>
      </div>
    </div>
  </body>
</html>
