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
$sql = "SELECT * FROM usuarios";
$resultado = mysqli_query($conexao, $sql);
?>
<a href="form_usuario.php">Novo Usuário</a>
<table border="1">
<tr>
<td>Foto</td>
<td>Nome</td>
<td>Email</td>
<td>Tipo</td>
<td>Interesses</td>
<td>Ações</td>
</tr>
<?php while($u = mysqli_fetch_array($resultado)) { ?>
<tr>
<td><img src="imagem_usuario/<?php echo $u['foto']; ?>" width="80"></td>
<td><?php echo $u['nome']; ?></td>
<td><?php echo $u['email']; ?></td>
<td><?php echo $u['tipo']; ?></td>
<td><?php echo $u['interesses']; ?></td>
<td>
<a href="form_usuario.php?id=<?php echo $u['idusuarios']; ?>">Editar</a>
<a href="excluir_usuario.php?id=<?php echo $u['idusuarios']; ?>">Excluir</a>
</td>
</tr>
<?php } ?>
</table>
</body>
</html>