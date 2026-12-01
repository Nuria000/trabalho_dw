<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
</head>
<body>
<link rel="stylesheet" href="style.css">
<?php
require_once "conexao.php";
$sql = "SELECT * FROM cursos";
$resultado = mysqli_query($conexao, $sql);

echo "<h2>Lista de Cursos</h2>";
echo "<br><br>";

echo "<table border='1'>";
echo "<tr>";
echo "<th>ID</th>";
echo "<th>Titulo</th>";
echo "<th>Preco</th>";
echo "<th>Carga Horaria</th>";
echo "<th>Nota</th>";
echo "<th>Acoes</th></tr>";

while($c = mysqli_fetch_array($resultado)){
echo "<tr>";
echo "<td>" . $c['idcursos'] . "</td>";
echo "<td>" . $c['titulo'] . "</td>";
echo "<td>" . $c['preco'] . "</td>";
echo "<td>" . $c['carga_horaria'] . "</td>";
echo "<td>" . $c['nota'] . "</td>";
echo "<td><a href='editar_curso.php?id=" . $c['idcursos'] . "'>Editar</a> | <a href='excluir_curso.php?id=" . $c['idcursos'] . "'>Excluir</a></td>";
echo "</tr>";
}
echo "</table>";
?>
</body>
</html>