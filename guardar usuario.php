<?php

include("conexion.php");

header('Content-Type: text/plain; charset=utf-8');

if(!isset($conn)){
    echo "Error: conexión no disponible";
    exit;
}

if(
    isset($_POST['nombre']) &&
    isset($_POST['email']) &&
    isset($_POST['telefono'])
){

    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);

    // Sentencia preparada para evitar inyección SQL
    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, telefono) VALUES (?, ?, ?)");
    if(!$stmt){
        echo "Error en la preparación de la consulta: " . $conn->error;
        $conn->close();
        exit;
    }

    $stmt->bind_param('sss', $nombre, $email, $telefono);
    if($stmt->execute()){
        echo "Guardado correctamente";
    }else{
        echo "Error al guardar: " . $stmt->error;
    }

    $stmt->close();

}else{
    echo "Faltan datos";
}

$conn->close();

?>