<?php

// Vérification que le formulaire a été soumis en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des champs du formulaire et nettoyage des espaces
    $nom = isset($_POST['valNom']) ? trim($_POST['valNom']) : '';
    $prenom = isset($_POST['valPrenom']) ? trim($_POST['valPrenom']) : '';
    $points = isset($_POST['valPoints']) ? (int) $_POST['valPoints'] : 0;

    // Insertion en base uniquement si le nom et le prénom sont renseignés
    if ($nom !== '' && $prenom !== '') {
        // Paramètres de connexion MySQL (voir spécifications TP7)
        $host = "localhost";
        $user = "root";
        $password = "";
        $dbname = "db_persons";
        $port = 3306;

        // Construction du DSN (vu slide 80)
        $dsn = "mysql:host=" . $host . ";port=" . $port . ";dbname=" . $dbname . ";charset=utf8mb4";

        // Création de l'instance PDO (vu slide 82)
        $pdo = new PDO($dsn, $user, $password);

        // Préparation et exécution de la requête d'insertion (vu slide 91)
        $sql = "INSERT INTO person (nom, prenom, points) VALUES (:nom, :prenom, :points)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            "nom" => $nom,
            "prenom" => $prenom,
            "points" => $points
        ]);
    }
}

// Redirection vers index.php après l'ajout
header('Location: index.php');
exit();