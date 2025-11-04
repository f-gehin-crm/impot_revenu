<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcul Impôt</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php

  require "models/Contribuable.php";
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            if (isset($_POST['envoyer']) && isset($_POST["nom"]) && !empty(["nom"]) && isset($_POST['revenu']) && !empty($_POST["revenu"]) && strlen($_POST["nom"])>0) {
             echo "test";
             
                $nom = htmlspecialchars($_POST['nom']);
                $revenu = floatval($_POST['revenu']);


                $monContribuable = new Contribuable($nom, $revenu);
                $montant = $monContribuable->calculImpot();
            }
             else {
             $montant="remplir tous les champs";
        
        }
        }
       


?>
    <div class="container">

 

        <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="POST" enctype="multipart/form-data" > 
            <fieldset>
                <legend>Calcul de l'Impôt sur le Revenu</legend>

                <label for="nom">Nom Contribuable</label>
                <input type="text" id="nom" name="nom" required>

                <label for="revenu">Revenu Annuel</label>
                <input type="number" id="revenu" name="revenu" min="0" required>

                <button type="submit" name="envoyer">Calculer</button>

                <label for="impot">Impôt sur le revenu annuel</label>
                <input type="text" id="impot" name="impot" value="<?php echo $montant??"0 €" ?> "   readonly="true" >
                

            </fieldset>
        </form>
    </div>
</body>
</html>

