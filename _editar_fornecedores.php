<?php
// _editar_fornecedores.php
include 'conexao.php';
$id_fornecedor	 = $_POST['id_fornecedor'];  // recebe o valor do input
$nome_fornecedor = $_POST['nome_fornecedor'];
$cpf_cnpj	 = $_POST['cpf_cnpj'];
$cep	 = $_POST['cep'];
$logradouro	 = $_POST['logradouro'];
$numero	 = $_POST['numero'];
$complemento	 = $_POST['complemento'];
$bairro	 = $_POST['bairro'];
$cidade	 = $_POST['cidade'];
$uf	 = $_POST['uf'];
$sql = "update fornecedores set nome_fornecedor= '$nome_fornecedor',
cpf_cnpj='$cpf_cnpj',
cep='$cpf_cnpj',
logradouro='$logradouro',
numero='$numero',
complemento='$complemento',
bairro='$bairro',
cidade='$cidade',
uf='$uf' = '$nome_fornecedor' where id_fornecedor = '$id_fornecedor' ";
$editar = mysqli_query($conexao,$sql);
?>
<center>
<h4>Fornecedor alterado com Sucesso</h4>
<a href="lista_fornecedores.php" role="button" class="btn btn-sm btn-primary btn">Voltar</a>
</center>
