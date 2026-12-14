<?php

$host = "localhost" ;
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

// DSN vu slide 80
$dsn="mysql:host=".$host.";port=".$port.";dbname=".$dbname.";charset=utf8mb4";

// Création d'une instance de la classe PDO vu slide 82
$pdo = new PDO($dsn, $user, $password);

//construction de la requête SQL vu slide 83
$stmt = $pdo->query("SELECT * FROM person ORDER BY id ASC");
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

$lignes = count($persons);
$totalPoints = 0;

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>CRUD-Persons</title>
</head>

<body>
    <div id="table_container">
        <!-- Le formulaire entoure le tableau pour envoyer les cases cochées -->
        <form action="deletePerson.php" method="POST">
        <table>
            <thead>
                <tr>
                    <th class="col_number">N°</th>
                    <th class="col_text">Nom</th>
                    <th class="col_text">Prénom</th>
                    <th class="col_number">Points</th>
                    <th class="col_chkbox">Select</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Génération des lignes du tableau avec foreach et echo (voir slides 25-28, 61, 69)
                foreach ($persons as $row) {
                    $totalPoints += (float) $row['points'];
                    echo "<tr>";
                    echo "<td class='col_number'>".$row['id']."</td>";
                    echo "<td class='col_text'>".htmlspecialchars($row['nom'])."</td>";
                    echo "<td class='col_text'>".htmlspecialchars($row['prenom'])."</td>";
                    echo "<td class='col_number'>".$row['points']."</td>";
                    echo "<td class='col_chkbox'><input type='checkbox' name='selected_rows[]' value='".$row['id']."'></td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
        <!-- Zone de résumé p1, p2, p3 (voir slides 27-28, 61) -->
        <div id="container_summary">
            <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?php echo $totalPoints; ?></p>
        </div>

        <!-- Boutons de navigation vers les autres pages -->
        <div id="container_btn">
            <a href="datajson.php" class="btn-consol">Console Tableau</a>
            <button type="submit" class="btn-del">Supprimer</button>
            <a href="formUpdate.php" class="btn-maj">Modifier</a>
            <a href="formAdd.php" class="btn-add">Ajouter</a>
        </div>
        </form>
    </div>
</body>

</html>
