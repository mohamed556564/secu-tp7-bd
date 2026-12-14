<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>mise a jour d'une personne</title>
</head>

<body>
    <div id="table_container">
        <!-- Formulaire de mise à jour envoyé en POST vers updatePerson.php (voir slides 76, 90-93) -->
        <form action="updatePerson.php" method="POST">
            <div id="form_container">
                <div class="form_group">
                    <label for="form_id">id:</label>
                    <input type="number" id="form_id" name="valId" required>
                </div>
                <div class="form_group">
                    <label for="form_nom">Nom:</label>
                    <input type="text" id="form_nom" name="valNom" required>
                </div>
                <div class="form_group">
                    <label for="form_prenom">Prénom:</label>
                    <input type="text" id="form_prenom" name="valPrenom" required>
                </div>
                <div class="form_group">
                    <label for="form_points">Points:</label>
                    <input type="number" id="form_points" name="valPoints" required>
                </div>
                <div id="container_btn">
                    <!-- Bouton de soumission du formulaire vers updatePerson.php (voir slides 90-93) -->
                    <button type="submit" class="btn-add">mettre à jour</button>
                                            <!-- Bouton annuler qui retourne vers index.php sans modifier la session -->
                        <a href="index.php" class="btn-add">Annuler</a>
                </div>
            </div>
        </form>
    </div>
</body>

</html>