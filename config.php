<?php
function connexionBD() {
    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "inscripion";

    $conn = new mysqli($host, $user, $password, $dbname);

    if ($conn->connect_error) {
        die("Erreur de connexion : " . $conn->connect_error);
    }

    return $conn;
}
?>
