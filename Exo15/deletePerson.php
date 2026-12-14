<?php

// Vérification de la soumission du formulaire en POST (voir slides 67, 76, 90-93)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Rassembler les IDs à supprimer (checkboxes OU formulaire valId)
    $ids = [];
    if (!empty($_POST['selected_rows']) && is_array($_POST['selected_rows'])) {
        $ids = $_POST['selected_rows'];
    } elseif (isset($_POST['valId'])) {
        $ids = [$_POST['valId']];
    }

    // 2. Connexion PDO + suppression ligne par ligne
    if (!empty($ids)) {
        $dsn = "mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8mb4";
        $pdo = new PDO($dsn, "root", "");

        $stmt = $pdo->prepare("DELETE FROM person WHERE id = :id");
        foreach ($ids as $id) {
            $id = (int) $id;
            if ($id > 0) {
                $stmt->execute([':id' => $id]);
            }
        }

        // 3. Renumérotation des ids : 1, 2, 3... sans trous
        $pdo->exec("SET @n := 0");
        $pdo->exec("UPDATE person SET id = (@n := @n + 1) ORDER BY id");
        // Le prochain ajout reprendra après le dernier id
        $pdo->exec("ALTER TABLE person AUTO_INCREMENT = 1");
    } else {
        // Aucune case cochée : on propose la suppression par ID
        header('Location: formDelete.php');
        exit();
    }
}

header('Location: index.php');
exit();