<?php
include 'db_connect.php';

$id = $_POST['id'];

$stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);

if($stmt->execute()){
    echo json_encode(["message" => "Usuario eliminado"]);
}else{
    echo json_encode(["message" => $stmt->error]);
}
?>