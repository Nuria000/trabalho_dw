<?php
if(isset($_GET["valor"])){
$valor = $_GET["valor"];
} else {
$valor = "";
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Pesquisar Usuário</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Pesquisar Usuário</h2>

<form action="pesquisar_usuario.php">
Nome ou email:<br>
<input type="text" name="valor" value="<?php echo $valor; ?>">
<input type="submit" value="Pesquisar">
<a href="listar_usuario.php">Voltar</a>
</form>
<br>

<?php
if(isset($_GET["valor"])){
$valor = $_GET["valor"];
require_once "conexao.php";

$busca = "%" . $valor . "%";
$sql = "SELECT * FROM usuarios WHERE nome LIKE ? OR email LIKE ?";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "ss", $busca, $busca);
mysqli_stmt_execute($comando);
$resultado = mysqli_stmt_get_result($comando);

while($usuario = mysqli_fetch_array($resultado)){
echo "<p>";
echo "<img src='" . $usuario['foto'] . "' width='60'> ";
echo $usuario['nome'] . " - " . $usuario['email'];
echo " <a href='editar_usuario.php?id=" . $usuario['idusuarios'] . "'>Editar</a>";
echo " <a href='excluir_usuario.php?id=" . $usuario['idusuarios'] . "'>Excluir</a>";
echo "</p>";
}
}
?>

</body>
</html>