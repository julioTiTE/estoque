<!-- inserir_fornecedores.php -->
<html>
<head>
  <title>Inclusão de fornecedores</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
  <!-- jquery é uma biblioteca feita em javascript que auxilia o desenvolvedor
      em programação mais avançada. Uma das funções é decodificar o Json --> 
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Função em Javascript utilizando o decodificador o jquery
   Essa função pega o CNPJ digitado e executa a API. Em seguida captura os valores
   para dentro dos inputs e o comando para isso é o document.get........ -->
  <script>
    function consultarCNPJ() { 
      var cnpj = document.getElementById('cnpj').value;      
      // Consulta o CNPJ
      $.getJSON('https://minhareceita.org/' + cnpj , function(data) {
        if (!data.erro) {
          document.getElementById('razao_social').value = data.razao_social;
          document.getElementById('cep').value = data.cep;
          document.getElementById('logradouro').value = data.descricao_tipo_de_logradouro + ' ' + data.logradouro;
          document.getElementById('numero').value = data.numero;
          document.getElementById('complemento').value = data.complemento;
          document.getElementById('bairro').value = data.bairro;
          document.getElementById('cidade').value = data.municipio;
          document.getElementById('estado').value = data.uf;
        } else {
          alert('CNPJ não encontrado.');
        }
      });
    }
  </script>  
</head>
<body>
<?php  
include 'menu.php'
?>
  <div class="container">
  <h1>Inclusão de fornecedores</h1>
  
  <form action="_inserir_fornecedores.php" method="post">
  <p>Para testar: 03.709.814/0001-98</p>
    <label for="CNPJ">CNPJ:</label>
    <input type="text" id="cnpj" name="cnpj" maxlength="20" class="form-control"  required>
    <button type="button" class="btn btn-primary" onclick="consultarCNPJ()">Consultar</button>
 
    <br>
    <label for="Razão Social" class="form-label">Razão Social:</label>
    <input type="text" id="razao_social" name="razao_social" class="form-control">     
    
    <br>
    <label for="CEP" class="form-label">Cep:</label>
    <input type="text" id="cep" name="cep" class="form-control">    
    
    <br>
    <label for="logradouro" class="form-label">Logradouro:</label>
    <input type="text" id="logradouro" name="logradouro" class="form-control">
 
    <br>
    <label for="Numero" class="form-label">Numero:</label>
    <input type="text" id="numero" name="numero" class="form-control">
 
    <br>
    <label for="Complemento" class="form-label">Complemento:</label>
    <input type="text" id="complemento" name="complemento" class="form-control">
    <!-- readonly -->
 
    <br>
    <label for="bairro" class="form-label">Bairro:</label>
    <input type="text" id="bairro" name="bairro" class="form-control">
    
    <br>
    <label for="cidade">Cidade:</label>
    <input type="text" id="cidade" name="cidade" class="form-control">
    
    <br>
    <label for="estado">Estado:</label>
    <input type="text" id="estado" name="estado" class="form-control"
>
    <button type="submit" id="botao" class="btn btn-primary">Incluir</button>
 
  </form>
  </div>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>