<?php
include 'db_connect.php';

$id = $_POST['id'];
$username = $_POST['username'];
$email = $_POST['email'];

$stmt = $conn->prepare("UPDATE usuarios SET username=?, email=? WHERE id=?");
$stmt->bind_param("ssi", $username, $email, $id);

if($stmt->execute()){
    echo json_encode(["message" => "Usuario actualizado"]);
}else{
    echo json_encode(["message" => $stmt->error]);
}
?>