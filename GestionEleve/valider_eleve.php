<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>Vérification élève</title>
    <link rel="stylesheet" href="../css/standard.css">
    <style>
      a {
        text-decoration: none;
        color: #6495ED;
      }
    </style>
  </head>
  <body>
    <div id="container">
      <div id="center">

        <h1>Récapitulatif des informations</h1>
        <?php

          $nom = $_POST['nom'];
          $prenom = $_POST['prenom'];


          //Vérification des format de données entrées
          if (empty($_POST['nom']) || empty($_POST['prenom']) || is_numeric($_POST['nom']) || is_numeric($_POST['prenom']) || is_numeric($_POST['email'])) {
            print('<script type="text/javascript"> alert("Veuillez remplir tous les champs et dans le bon format !"); </script>');
          } else {

            //Connection base de donnée
            require_once __DIR__ . '/../config/database.php';


            foreach($_POST as $key => $value) {
              echo '<br>'.ucfirst($key).': '.$value;
            }
            echo '<form action="ajouter_eleve.php" method="POST">';
            foreach($_POST as $key => $value) {
              echo '<input type="hidden" name="'.$key.'" value="'.$value.'"> ';
            }
            echo '<input type="submit" value="Confirmer">';
            echo '</form>';
            echo '<br>';

            echo '<br> <a href="ajout_eleve.html">Annuler</a>';
        }
        ?>

      </div>
    </div>
  </body>
</html>
