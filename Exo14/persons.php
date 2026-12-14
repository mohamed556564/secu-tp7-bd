<?php

$host = "localhost" ;
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;

// DSN vu slide 80
$dsn="mysql:host=".$host.";port=".$port.";dbname=".$dbname;

// Création d'une instance de la classe PDO vu slide 82
$pdo = new PDO($dsn, $user, $password);

//construction de la requête SQL vu slide 83
$stmt = $pdo->query("SELECT * FROM person");

?>

<?php
echo"<h1>Result:</h1>";
?>

<table border="1">
    <?php
    //Recupereration des données vu slide 84
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['nom']."</td>";
        echo "<td>".$row['prenom']."</td>";
        echo "<td>".$row['points']."</td>";
        echo "</tr>";
    }
    ?>
</table>
