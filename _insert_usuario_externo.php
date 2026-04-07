<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
<?php
//_insert_usuario_externo.php
include 'conexao.php';


$nomeusuario = $_POST['nome_usuario'];
$email = $_POST['email_usuario'];
$senha= $_POST['senha'];


$sql = "SELECT * FROM usuarios WHERE email_usuario = '$email'";
$busca = mysqli_query($conexao,$sql);
$existe=0; // 0 não foi cadastradado ainda
while ($array = mysqli_fetch_array($busca)) {​​​​​​​
    $existe = 1;  // Achou? Então, 1 representa que encontrou o e-mail já cadastrado    
}​​​​​​​
if($existe=1){​​​​​​​ 
    ?>
    <center>
    <br/>
    <br/>
    <h1>E-mail já cadastrado</h1>
    <br/>
    <p><a href="cadastro_usuario_externo.php" class="btn btn-primary">Voltar</a></p>
    </center>
<?php
}​​​​​​​
else{​​​​​​​
$sql = "INSERT INTO usuarios(nome_usuario,email_usuario,senha)
 values ('$nomeusuario','$email','$senha')";
$inserir = mysqli_query($conexao, $sql);
?>
    <!-- CSS only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
<div class="container" style="width: 500px; margin-top: 20px">
<center>
<h4>Usuário Adicionado com Sucesso</h4>
</center>
<div style="padding-top: 20px">
<center>    
<a href="index.php" role="button" class="btn btn-sm btn-primary btn">Voltar</a>
</center>
</div>
<?php  // fechar o IF
}​​​​​​​?>

