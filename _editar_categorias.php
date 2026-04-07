<?php
// _editar_categorias.php

include 'conexao.php';
$id_categoria = $_POST['id_categoria'];
$desc_categoria = $_POST['desc_categoria']; // recebe o valor do input

$sql = "update categoria set desc_categoria = '$desc_categoria' where id_categoria = '$id_categoria' ";
$editar = mysqli_query($conexao,$sql);
?>


<center>
<h4>Categoria Alterada com Sucesso</h4>
<a href="lista_categorias.php" role="button" class="btn btn-sm btn-primary btn">Voltar</a>
</center>
