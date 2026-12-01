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
$sql = "SELECT * FROM cursos";
$resultado = mysqli_query($conexao, $sql);
?>
<a href="form_curso.php">Novo Curso</a>
<table border="1">
<tr>
<td>Foto</td>
<td>Nome</td>
<td>Descrição</td>
<td>Carga Horária</td>
<td>Ações</td>
</tr>
<?php while($c = mysqli_fetch_array($resultado)) { ?>
<tr>
<td><img src="imagem_curso/<?php echo $c['foto']; ?>" width="80"></td>
<td><?php echo $c['nome']; ?></td>
<td><?php echo $c['descricao']; ?></td>
<td><?php echo $c['carga_horaria']; ?></td>
<td>
<a href="form_curso.php?id=<?php echo $c['idcursos']; ?>">Editar</a>
</td>
</tr>
<?php } ?>

</table>
</body>
</html>