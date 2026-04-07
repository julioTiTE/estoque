<!DOCTYPE html>
<html>
<head>
    <title>Sistema de Login</title>
    <meta charset="utf-8">
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
<style type="text/css">
    #tamanho {
        width: 350px;
        -webkit-box-shadow: 10px 10px 25px -8px rgba(115,108,115,1);
        -moz-box-shadow: 10px 10px 25px -8px rgba(115,108,115,1);
        box-shadow: 10px 10px 25px -8px rgba(115,108,115,1);    
  
    }
</style>

</head>
</body>
<center>
    <div class="container" id="tamanho" style="margin-top: 100px; border-radius: 15px; border: 2px solid #f3f3f3>
        <div style="padding: 10px">
        <img src="images/logotipo.jpg" width="200px">
        <form action="index1.php" method="post">
            <div class="form-group">
                <label>Usuario</label>
                <input type="email" name="email_usuario" class="form-control" required>
    </div>
    <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" class="form-control" required>
    </div>
        <div style="text-align: right;">
        <br/>
        <button type="submit" id="botao" class="btn btn-primary">Entrar</button>
    </div>
</div>
</center>
<div style="margin-top: 10px">
<center>
    <small>Você não possui cadastro? Clique <a href="Cadastro_usuario_externo.php">
        aqui</a></small>
</center>

</div>

</html>
