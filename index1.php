<?php
// index1.php
include 'conexao.php';
$usuario = $_POST['email_usuario'];
$senhausuario = $_POST['senha']; 
$id_usuario = 0;
$sql = "SELECT * FROM usuarios WHERE email_usuario = '$usuario' AND 
senha = '$senhausuario'";
$busca = mysqli_query($conexao,$sql);

 

while ($array = mysqli_fetch_array($busca)) {
    $id_usuario = $array['id_usuario'];
    $usuario = $array['mail_usuario'];
    $senhausuario = $array['senha_usuario'];
    header('location:principal.php?id_usuario='.$id_usuario);
}
if ($id_usuario == 0) {
  header('location:usuario_recusado.php');
}
?