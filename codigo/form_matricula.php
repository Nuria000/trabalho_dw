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
$data_matricula = "";
$status_matricula = "";
$nota_final = "";
$idusuarios_sel = 0;
$idcursos_sel = 0;

if (isset($_GET['id'])) {
$id = $_GET['id'];
$sql = "SELECT * FROM matriculas WHERE idmatriculas = $id";
$resultado = mysqli_query($conexao, $sql);
$linha = mysqli_fetch_array($resultado);
$data_matricula = $linha['data_matricula'];
$status_matricula = $linha['status_matricula'];
$nota_final = $linha['nota_final'];
$idusuarios_sel = $linha['idusuarios'];
$idcursos_sel = $linha['idcursos'];
}

$usuarios = mysqli_query($conexao, "SELECT * FROM usuarios");
$cursos = mysqli_query($conexao, "SELECT * FROM cursos");
?>

<form action="salvar_matricula.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?php echo $id; ?>">
Usuario: <br>
<select name="idusuarios">
<?php while ($u = mysqli_fetch_array($usuarios)) { ?>
<option value="<?php echo $u['idusuarios']; ?>" <?php if ($u['idusuarios'] == $idusuarios_sel) echo "selected"; ?>><?php echo $u['nome']; ?></option>
<?php } ?>
</select> <br><br>
Curso: <br>
<select name="idcursos">

<?php while ($c = mysqli_fetch_array($cursos)) { ?>
<option value="<?php echo $c['idcursos']; ?>" <?php if ($c['idcursos'] == $idcursos_sel) echo "selected"; ?>><?php echo $c['titulo']; ?></option>
<?php } ?>
</select> <br><br>
Data: <br>
<input type="date" name="data_matricula" value="<?php echo $data_matricula; ?>"> <br><br>
Status: <br>
<input type="text" name="status_matricula" value="<?php echo $status_matricula; ?>"> <br><br>
Nota Final: <br>
<input type="text" name="nota_final" value="<?php echo $nota_final; ?>"> <br><br>
Imagem: <br>
<input type="file" name="foto"> <br><br>

<input type="submit" value="Cadastrar">
</form>
</body>
</html>