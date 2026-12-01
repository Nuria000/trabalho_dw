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

$id = 0;
$titulo = "";
$preco = "";
$carga_horaria = "";
$nota = "";

if (isset($_GET['id'])) {
$id = $_GET['id'];
$sql = "SELECT * FROM cursos WHERE idcursos = $id";
$resultado = mysqli_query($conexao, $sql);
$linha = mysqli_fetch_array($resultado);
$titulo = $linha['titulo'];
$preco = $linha['preco'];
$carga_horaria = $linha['carga_horaria'];
$nota = $linha['nota'];
}
?>

<form action="salvar_curso.php" method="post">
<input type="hidden" name="id" value="<?php echo $id; ?>">
Titulo: <br>
<input type="text" name="titulo" value="<?php echo $titulo; ?>"> <br><br>
Preco: <br>
<input type="text" name="preco" value="<?php echo $preco; ?>"> <br><br>
Carga Horaria: <br>
<input type="text" name="carga_horaria" value="<?php echo $carga_horaria; ?>"> <br><br>
Nota: <br>
<input type="text" name="nota" value="<?php echo $nota; ?>"> <br><br>

<input type="submit" value="Cadastrar">
</form>
</body>
</html>
