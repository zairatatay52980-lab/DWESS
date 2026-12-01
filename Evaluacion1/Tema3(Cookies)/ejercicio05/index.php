<?php
session_start();

$usuarios = [
    "zaira" => "1234",
    "admin" => "admin1",
    "usuario" => "user1"
];

if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

if (isset($_POST["usuario"]) && isset($_POST["password"])) {
    $user = $_POST["usuario"];
    $pass = $_POST["password"];

    if (isset($usuarios[$user]) && $usuarios[$user] === $pass) {
        $_SESSION["login"] = $user; 
        header("Location: index.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}

require "index.view.php";

?>

