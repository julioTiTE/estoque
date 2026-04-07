<?php
// _inserir_categoria.php
include 'conexao.php'; // Conexão com o banco
$desc_categoria = $_POST['desc_categoria']; // recebe o valor do input
$sql = "INSERT INTO `categoria` (`desc_categoria`) VALUES ('$desc_categoria')";
$inserir = mysqli_query($conexao,$sql);

?>

<center>	
<a href="lista_categorias.php">Voltar</a>
</center>

