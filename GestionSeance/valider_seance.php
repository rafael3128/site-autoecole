<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>Valider une séance</title>
    <link rel="stylesheet" href="../css/standard.css">
  </head>
  <body>
    <div id="container">
      <div id="center">
        <h1>Valider la séance:</h1>
        <?php
          // Var de connection
          require_once __DIR__ . '/../config/database.php';

          $idseance = $_POST['idseance'];

          $query = "SELECT * FROM inscription INNER JOIN eleves on inscription.ideleve = eleves.ideleve WHERE idseance=$idseance";
          $result = mysqli_query($connect, $query);

          if (!$result) {
            echo "<br>Erreur: ".mysqli_error($connect);
          }

          //Création du formulaire pour rentrer les notes de chaque élève
          echo "<form action='../GestionEleve/noter_eleve.php' method='post' >";
          echo "<input type='hidden' name='idseance' value=$idseance>";

          while ($row = mysqli_fetch_array($result, MYSQL_NUM)) {
            echo "Attribuer à : ".$row[6]." ".$row[5]. " la note ";
            echo "<input type='number' min='0' max='40' name='".$row[1]."' value='".$row[2]."' >";
            echo"</br>";
          }

          echo "<input type='submit' value='Valider'>";

          // Fermeture de connexion
          mysqli_close($connect);
         ?>
      </div>
    </div>
  </body>
</html>
