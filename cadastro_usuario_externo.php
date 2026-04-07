<!---cadastro_usuario_externo--->
<html>
<head>
    <meta charset="utf-8">
    <title>Cadastro de usuario - Inclusao</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>
<body>
    <div style="padding: 10px">
    <div class="container" style="widht: 400px; margin-top: 40px">
     <img src="images/logotipo.jpg" widht="200px">
     <h3>Cadastro de Usuários</h3>
     <br>
    <form action="_insert_usuario_externo.php" method="post">
        <div class="form-group">
            <label>Nome do usuario</label>
            <input type="text" name="nome_usuario" class="form-control" required>
</div>
<div class="form-group">
    <label>Email</label>
    <input type="text" name="email_usuario" class="form-control" required>
<div class="form-group">
    <label>Senha do usuario</label>
    <input type="password" name="senha" id="senha" class="form-control" required>
</div>
<div class="form-group">
    <label>Repetir senha</label>
    <input type="password" name="senhausuario2" class="form-control" required oninput="validaSenha(this)">
    <small>A senha deve ser igual a de cima.</small>
</div>
<div style="text-align: right;">
<button type="submit" id="botao" class="btn btn-primary">Gravar</button>
</div>    
</form>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
<script>
    function validaSenha (input){
        if (input.value != document.getElementById('txtSenha').value) {
        } else {
            input.setCustomValidity('');
        }
        }
    </script>
</body>
</html>