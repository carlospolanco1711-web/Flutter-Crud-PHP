<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");

include 'db_connect.php';

if(!isset($_POST['username'], $_POST['email'], $_POST['password'])){
    echo json_encode(["error" => "No hay datos POST"]);
    exit;
}

$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO usuarios (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $password);

if($stmt->execute()){
    echo json_encode(["message" => "Usuario agregado con exito"]);
}else{
    echo json_encode(["error" => $stmt->error]);
}

$stmt->close();
$conn->close();