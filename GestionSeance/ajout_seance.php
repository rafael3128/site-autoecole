<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8" http-equiv="content-type">
    <title>Ajouter une séance</title>
    <link rel="stylesheet" href="../css/standard.css">
  </head>
  <body>
    <div id="container">
      <div id="center">
        <h1>Ajout d'une séance</h1>

        <form action="ajouter_seance.php" method="post" >
        </br> Date :
          <input type = "date" name="date" value="2020-09-19"/>
        </br> Effectif Max :
          <input type = "number" name="effmax" min="0"/>
        </br>
        <?php
          require_once __DIR__ . '/../config/database.php';

          $query = "SELECT * FROM themes WHERE supprime=0";
          $result = mysqli_query($connect,$query);

          //Affichage dynamique de tous les thèmes
          echo "Veuillez choisir un thème: <select name='theme'>";
          while ($row = mysqli_fetch_array($result, MYSQL_NUM)) {

            echo "<option value ='$row[0]'>";
            echo $row[1];
            echo "</option>";
          }
          echo "</select>";

          mysqli_close($connect);
         ?>
         <br>
         <input type="submit" value="Valider" >
      </div>
    </div>
  </body>
</html>
