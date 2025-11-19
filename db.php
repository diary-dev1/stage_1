<?php
$host = 'localhost';
$dbname = 'smmc_hse_db';
$user = 'root';
$pass = '';
$mysqli = new mysqli($host, $user, $pass, $dbname);
if ($mysqli->connect_error) {
    die("Échec de la connexion : " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8");
?>
