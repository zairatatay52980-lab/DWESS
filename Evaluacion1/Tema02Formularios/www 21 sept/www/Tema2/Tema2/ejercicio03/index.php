<?php

$datos = null;
$error = null;

// 1. ¿Me están llegando datos del formulario en $_POST?
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recogemos los datos enviando valores por defecto si no existen
    $asunto = $_POST["asunto"] ?? "";
    $nombre = $_POST["nombre"] ?? "";
    $email = $_POST["email"] ?? "";
    $motivo = $_POST["motivo"] ?? "";
    $mensaje = $_POST["mensaje"] ?? "";

    // Validar que los campos obligatorios no estén vacíos mediante empty()
    if (empty($asunto) || empty($nombre) || empty($email) || empty($motivo) || empty($mensaje)) {
        $error = "Por favor, rellenanos todos los campos antes de enviar.";
    } else {
        // Preparar los datos para la vista
        $datos = [
            "asunto"  => $asunto,
            "nombre"  => $nombre,
            "email"   => $email,
            "motivo"  => $motivo,
            "mensaje" => $mensaje
        ];
    }
}

// 2. Cargo la Vista
require "index.view.php";