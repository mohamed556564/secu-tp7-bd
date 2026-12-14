<?php

// Vérification que le formulaire a été soumis en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des champs du formulaire et nettoyage des espaces
    $id = isset($_POST['valId']) ? intval($_POST['valId']) :0;
    $nom = isset($_POST['valNom']) ? trim($_POST['valNom']) : '';
    $prenom = isset($_POST['valPrenom']) ? trim($_POST['valPrenom']) : '';
    $points = isset($_POST['valPoints']) ? (int) $_POST['valPoints'] : 0;

    // mise a jour de la base uniquement si le nom et le prénom sont renseignés
    if ($nom !== '' && $prenom !== '' && $id > 0) {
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

        // Préparation et exécution de la requête de mise à jour (vu slide 91)
        $sql = "UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            "nom" => $nom,
            "prenom" => $prenom,
            "points" => $points,
            "id" => $id,
        ]);
    }
    
}

// Redirection vers index.php après la mise à jour
header('Location: index.php');
exit();