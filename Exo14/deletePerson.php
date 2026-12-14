<?php

// Vérification de la soumission du formulaire en POST (voir slides 67, 76, 90-93)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valId'])) {
    // Conversion de l'ID saisi vers l'index du tableau commençant à 0 (voir slides 62-63)
    $index = (int) $_POST['valId'];

    if ($index > 0) {
        // Paramètres de connexion MySQL (voir spécifications TP7)
        $host = "localhost";
        $user = "root";
        $password = "";
        $dbname = "db_persons";
        $port = 3306;

        // Construction du DSN (vu slide 80)
        $dsn = "mysql:host=" . $host . ";port=" . $port . ";dbname=" . $dbname;

        // Création de l'instance PDO (vu slide 82)
        $pdo = new PDO($dsn, $user, $password);

        $sql = "DELETE FROM person WHERE id = :id";
        $stmt = $pdo->prepare($sql);

        $stmt->execute(["id" => $index]);

        
    }
}
// Redirection vers persons.php après suppression
header('Location: persons.php');
exit();