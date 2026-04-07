<?php
//conexao.php
$servername	= "localhost"; // padrão do xampp
$database = "estoque"; // O nome do banco de dados que demos
$username = "root"; // padrão do xampp
$password = "";
// Criar conexão
$conexao= mysqli_connect($servername, $username, $password, $database);


?>