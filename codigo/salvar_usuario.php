<?php
require_once "conexao.php";

$id = $_POST['id'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$tipo = $_POST['tipo'];
$interesses = implode(",", $_POST['interesses']);
$foto = $_FILES['foto']['name'];

move_uploaded_file($_FILES['foto']['tmp_name'], "imagem_usuario/" . $foto);

if ($id == 0) {
$sql = "INSERT INTO usuarios (nome, email, senha, tipo, interesses, foto) VALUES ('$nome', '$email', '$senha', '$tipo', '$interesses', '$foto')";
mysqli_query($conexao, $sql);
} else {
$sql = "UPDATE usuarios SET nome='$nome', email='$email', senha='$senha', tipo='$tipo', interesses='$interesses', foto='$foto' WHERE idusuarios=$id";
mysqli_query($conexao, $sql);
}
header("Location: listar_usuario.php");

?>
 <link rel="stylesheet" href="style.css">