<?php
// require_once "verificar_sessao.php";
require_once "conexao.php";

$id = $_GET['id'];

$sql = "DELETE FROM usuarios WHERE idusuarios = $id";
mysqli_query($conexao, $sql);

header("Location: listar_usuario.php");
exit;
?>