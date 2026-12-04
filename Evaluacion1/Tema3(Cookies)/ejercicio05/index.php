<?php
<<<<<<< HEAD
session_start();

$usuarios = [
    "zaira" => "1234",
    "admin" => "admin1",
    "usuario" => "user1"
=======

session_start();

$usuarios =[

    $usuario = [
        "nombreUser" => "user1",
        "contraseña" => "123123"
    ]

    ];



    if(isset($_GET["logout"])){
        unset($_SESION["login"]);
        header("Location:index.php");
        exit;
    }

function iniciarLoggin($usuarios){
    if(isset($_GET["usuario"]) && isset($_GET["contraseña"])){
        $user = $_GET["usuario"];
        $password = $_GET["contraseña"];

        if(isset($usuarios[$user]) && $usuarios[$user] == $password){
            $_SESSION["login"]= $user;
            header("Location: index.php");
            exit;
        }else{
            $error="Usuario o contraseña incorrectos";
        }

    }


}

if (isset($_SESSION["login"])){
    header("Location: loggin.view.php");
    require "loggin.view.php";
}

require "index.view.php";


/*
session_start();

$usuarios = [
    "usuario" => "user1",
    "password" => "1234"
>>>>>>> e919779406a5a17c37eaa36c1a8331a77dc2bee8
];

if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

if (isset($_POST["usuario"]) && isset($_POST["password"])) {
    $user = $_POST["usuario"];
    $pass = $_POST["password"];

<<<<<<< HEAD
    if (isset($usuarios[$user]) && $usuarios[$user] === $pass) {
=======
    if (isset($usuarios[$user]) == $pass ) {
>>>>>>> e919779406a5a17c37eaa36c1a8331a77dc2bee8
        $_SESSION["login"] = $user; 
        header("Location: index.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}

<<<<<<< HEAD
require "index.view.php";
=======
if (isset($_SESSION["login"])){
    header("Location: loggin.view.php");
    require "loggin.view.php";
}

require "index.view.php";
*/
>>>>>>> e919779406a5a17c37eaa36c1a8331a77dc2bee8

?>

