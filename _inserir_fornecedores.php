<?php
// _inserir_fornecedores.php
include 'conexao.php'; // Conexão com o banco
$cpf_cnpj = $_POST['cnpj'];
$nome_fornecedor = $_POST['razao_social']; // recebe o valor do input
$cep = $_POST['cep'];
$logradouro = $_POST['logradouro'];
$numero = $_POST['logradouro'];
$complemento = $_POST['complemento'];
$bairro = $_POST['bairro'];
$cidade = $_POST['cidade'];
$uf = $_POST['estado'];
$sql = "INSERT INTO fornecedores
(cpf_cnpj,nome_fornecedor,cep,logradouro,numero,complemento,bairro,cidade,uf)
VALUES ('$cpf_cnpj','$nome_fornecedor','$cep','$logradouro','$numero','$complemento',
'$bairro','$cidade','$uf')";
//echo($sql);
$inserir = mysqli_query($conexao,$sql);
?>
<center>   
<a href="lista_fornecedores.php">Voltar</a>
</center>
