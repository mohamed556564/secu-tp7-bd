<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="style.css">
        <title>formDelete</title>
    </head>
    <body>
        <div id="table_container">
            <!-- Formulaire de suppression envoyé en POST vers deletePerson.php (voir slides 76, 90-93) -->
            <form action="deletePerson.php" method="POST">
                <div id="form_container">
                    <div class="form_group">
                        <label for="form_id">ID:</label>
                        <input type="number" id="form_id" name="valId" required>
                    </div>
                    <div id="container_btn">
                        <!-- Bouton de soumission du formulaire vers deletePerson.php (voir slides 90-93) -->
                        <button type="submit" class="btn-del">Supprimer</button>
                        <!-- Bouton annuler qui retourne vers index.php sans modifier la session -->
                        <a href="index.php" class="btn-add">Annuler</a>
                    </div>
                </div>
            </form>
        </div>
    </body>
</html>