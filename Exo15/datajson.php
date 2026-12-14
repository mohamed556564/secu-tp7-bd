<?php
// Paramètres de connexion MySQL (voir spécifications TP7)
$host = "localhost";
$port = 3306;
$dbname = "db_persons";
$user = "root";
$password = "";

// Construction du DSN (voir slide 80)
$dsn = "mysql:host=" . $host . ";port=" . $port . ";dbname=" . $dbname . ";charset=utf8mb4";

// Création de l'instance PDO (voir slide 82)
$pdo = new PDO($dsn, $user, $password);

// Récupération de toutes les lignes de la table person
$stmt = $pdo->query("SELECT * FROM person ORDER BY id ASC");
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcul du nombre de lignes et du total de points
$lignes = count($persons);
$points = 0;
foreach ($persons as $person) {
    $points += (int) $person['points'];
}

// Construction de la structure JSON
$dataJson = [
    'persons' => $persons,
    'lignes' => $lignes,
    'points' => $points
];

$jsonOutput = json_encode($dataJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Data JSON</title>
</head>

<body>
    <div id="table_container">
        <!-- Affichage formaté des données JSON -->
        <pre><?php echo htmlspecialchars($jsonOutput); ?></pre>

        <!-- Bouton de retour vers la page principale -->
        <div id="container_btn">
            <a href="index.php" class="btn-add">Retour</a>
        </div>
    </div>
</body>

</html>