<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>Statistique élève</title>
    <link rel="stylesheet" href="../css/standard.css">
  </head>
  <body>
    <div id="container">
      <div id="center">

        <h1>Statistiques de l'élève</h1>
        <?php

          // Var de connection
          require_once __DIR__ . '/../config/database.php';

          $ideleve = $_POST['ideleve'];

          $query = "SELECT * FROM inscription WHERE ideleve=$ideleve";
          $result = mysqli_query($connect,$query);

          if (!$result) {
            echo "<br>Erreur: ".mysqli_error($connect);
          }

          // Tableau statistiques
          $stats = array(
            'n' => 0,
            'min' => 40,
            'max' => 0,
            'sum' => 0,
            'reussite' => 0
          );

          // Récupération de toutes les notes + Opération stats
          while($row = mysqli_fetch_array($result, MYSQL_NUM)) {
            if($row[2] != -1) {
              if($row[2] < $stats['min']) $stats['min'] = $row[2];
              if($row[2] > $stats['max']) $stats['max'] = $row[2];
              if($row[2] >= 35) $stats['reussite'] ++;
              $stats['sum'] += $row[2];
              $stats['n']++;
            }
          }

          // Affichage des stats SI séance déjà faite
          if($stats['n'] != 0) {
            echo "<br> Note min: ".$stats['min'];
            echo "<br> Note max: ".$stats['max'];
            echo "<br> Moyenne: ".($stats['sum'] / $stats['n']);
            echo "<br> Réussite: ".(($stats['reussite'] / $stats['n'])*100)."%";
            echo "<br> Nombre de séance effectuée: ".$stats['n'];
          } else {
            echo "L'élève n'a pas encore fait de séance c'est pas bien.";
          }

         ?>
      </div>
    </div>
  </body>
</html>
