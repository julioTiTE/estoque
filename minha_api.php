<?php
//minha_api.php
//como construir e fornecer uma api
include 'conexao.php';
$sql = $conexao->query("SELECT * FROM fornecedores order by nome_fornecedor");
$res = array();
while($row=$sql->fetch_assoc())
{
    $res[] = $row;
}
echo json_encode($res); //o Json_encode é uma função php para transforma uma consulta em um json
?>