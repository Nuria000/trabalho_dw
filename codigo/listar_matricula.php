<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <link rel="stylesheet" href="style.css">
    <?php
require_once "conexao.php";
$sql = "SELECT m.*, u.nome, u.foto, c.titulo AS curso FROM 
matriculas m JOIN usuarios u ON m.idusuarios = u.idusuarios
 JOIN cursos c ON m.idcursos = c.idcursos";
 
$resultado = mysqli_query($conexao, $sql);
?>
<a href="form_matricula.php">Nova Matrícula</a>
<table border="1">
<tr>
<td>Foto</td>
<td>Nome</td>
<td>Curso</td>
<td>Data</td>
<td>Ações</td>
</tr>
<?php while($m = mysqli_fetch_array($resultado)) { ?>
<tr>
<td><img src="imagem_matricula/<?php echo $m['foto']; ?>" width="80"></td>
<td><?php echo $m['nome']; ?></td>
<td><?php echo $m['curso']; ?></td>
<td><?php echo $m['data_matricula']; ?></td>
<td>
<a href="form_matricula.php?id=<?php echo $m['idmatriculas']; ?>">Editar</a>

</td>
</tr>
<?php } ?>
</table>
</body>
</html>