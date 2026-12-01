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
$nome = "";
$email = "";
$tipo = "";

if (isset($_GET['id'])) {
$id = $_GET['id'];
$sql = "SELECT * FROM usuarios WHERE idusuarios = $id";
$resultado = mysqli_query($conexao, $sql);
$linha = mysqli_fetch_assoc($resultado);
$nome = $linha['nome'];
$email = $linha['email'];
$tipo = $linha['tipo'];
}
?>

<form action="salvar_usuario.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?php echo $id; ?>">
Nome: <br>
<input type="text" name="nome" value="<?php echo $nome; ?>"> <br><br>
E-mail: <br>
<input type="text" name="email" value="<?php echo $email; ?>"> <br><br>
Senha: <br>
<input type="text" name="senha"> <br><br>
Tipo: <br>
<input type="text" name="tipo" value="<?php echo $tipo; ?>"> <br><br>
Interesses: <br>
<input type="checkbox" name="interesses[]" value="musica"> Musica
<input type="checkbox" name="interesses[]" value="esporte"> Esporte
<input type="checkbox" name="interesses[]" value="robótica"> robótica
<input type="checkbox" name="interesses[]" value="leitura"> Leitura <br><br>
Foto: <br>
<input type="file" name="foto"> <br><br>

<input type="submit" value="Cadastrar">
</form>
</body>
</html>