<?php
require_once "conexao.php";

$titulo = $_POST['titulo'];
$preco = $_POST['preco'];
$carga_horaria = $_POST['carga_horaria'];
$nota = $_POST['nota'];

$sql = "INSERT INTO cursos (titulo, preco, carga_horaria, nota) VALUES ('$titulo', '$preco', '$carga_horaria', '$nota')";

mysqli_query($conexao, $sql);

header("Location: listar_curso.php");

?>
 <link rel="stylesheet" href="style.css">