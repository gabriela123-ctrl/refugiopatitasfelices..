<?php

header('Content-Type: application/json; charset=utf-8');
include("conexion.php");P

if(!isset($conn)){
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Error: conexión no disponible']);
    exit;
}

$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';

// Validación básica
if(strlen($nombre) < 2){ http_response_code(400); echo json_encode(['ok'=>false,'message'=>'Nombre inválido']); exit; }
if(!filter_var($email, FILTER_VALIDATE_EMAIL)){ http_response_code(400); echo json_encode(['ok'=>false,'message'=>'Email inválido']); exit; }
if(strlen($telefono) < 6){ http_response_code(400); echo json_encode(['ok'=>false,'message'=>'Teléfono inválido']); exit; }

try{
    $stmt = $conn->prepare("INSERT INTO usuarios (nombre,email,telefono) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $nombre, $email, $telefono);
    $stmt->execute();
    $stmt->close();

    echo json_encode(['ok' => true, 'message' => 'Guardado correctamente']);
} catch (Exception $e){
    http_response_code(500);
    echo json_encode(['ok'=>false,'message'=>'Error al guardar', 'error'=>$e->getMessage()]);
}

$conn->close();

?>