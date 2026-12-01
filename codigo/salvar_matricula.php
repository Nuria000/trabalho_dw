<?php
require_once "conexao.php";

$id = $_POST['id'];
$idusuarios = $_POST['idusuarios'];
$idcursos = $_POST['idcursos'];
$data_matricula = $_POST['data_matricula'];
$status_matricula = $_POST['status_matricula'];
$nota_final = $_POST['nota_final'];


if ($id == 0) {
$sql = "INSERT INTO matriculas (data_matricula, status_matricula, nota_final, idusuarios, idcursos) VALUES ('$data_matricula', '$status_matricula', '$nota_final', '$idusuarios', '$idcursos')";
mysqli_query($conexao, $sql);
} else {
$sql = "UPDATE matriculas SET data_matricula='$data_matricula', status_matricula='$status_matricula', nota_final='$nota_final', idusuarios='$idusuarios', idcursos='$idcursos', foto='$foto' WHERE idmatriculas=$id";
mysqli_query($conexao, $sql);
}
header("Location: listar_matricula.php");

?>
 <link rel="stylesheet" href="style.css">
