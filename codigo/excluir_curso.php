<?php
require_once "conexao.php";

$id = $_GET['id'];
$sql = "DELETE FROM cursos WHERE idcursos = $id";

mysqli_query($conexao, $sql);
header("Location: listar_curso.php");
exit;
?>