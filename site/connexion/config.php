<?php
// config.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

$mysqli = new mysqli("localhost", "root", "", "phisio_phelps");
if ($mysqli->connect_error) {
    die("Erreur de connexion SQL : " . $mysqli->connect_error);
}
