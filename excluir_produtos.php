<?php
// _excluir_produtos.php
include 'conexao.php'; // Conexão com o banco
$id_estoque = $_GET['id_estoque'];

$sql = "delete from estoque where id_estoque = '$id_estoque'";

$excluir = mysqli_query($conexao,$sql);
?>

<center>	
<h2>produto cadastrado com sucesso</h2>
<a href="lista_produtos.php">Voltar</a>
</center>

