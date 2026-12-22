<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../css/standard.css">
    <style>
      table {
        border-collapse: collapse;
        width: 100%;
      }
      table, tr, th, td {
        border: 1px solid #6495ED;
      }
    </style>
    <title>Calendrier élève</title>
  </head>
  <body>
    <div id="container">
      <div id="center">
        <h1>Planning de l'élève</h1>

        <table>
          <tr>
            <th>Nom du thème</th>
            <th>Date de la séance</th>
            <th>Descriptif de la séance</th>
            <th>Nombre de personnes maximum</th>
          </tr>
          <?php

            // Var de connection
            require_once __DIR__ . '/../config/database.php';

            $ideleve = $_POST['ideleve'];

            // Récup la date
            date_default_timezone_set('Europe/Paris');
            $date = date("Y\-m\-d");

            // Récupère les infos sur la seance, la date et le thème
            $query = "SELECT * FROM inscription
            INNER JOIN seances ON inscription.idseance = seances.idseance
            INNER JOIN themes ON seances.idtheme = themes.idtheme
            WHERE ideleve=$ideleve AND dateSeance > '".$date."'";

            $result = mysqli_query($connect,$query);

            if (!$result) {
              echo "<br>Erreur: ".mysqli_error($connect);
            }

            // On remplit la ligne du tableau correspondant à la séance i
            while($row = mysqli_fetch_array($result, MYSQL_NUM)) {
              echo '<tr>';
              echo '  <td>'.ucfirst($row[8]).'</td>';
              echo '  <td>'.$row[4].'</td>';
              echo '  <td>'.$row[9].'</td>';
              echo '  <td>'.$row[5].'</td>';
              echo '</tr>';
            }
          ?>
        </table>
      </div>
    </div>
  </body>
</html>
