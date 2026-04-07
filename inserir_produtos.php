<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Formulário de Cadastro</title>
 
  <!-- CSS only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
 
<style type="text/css">
  #tamanhoContainer{
    width: 500px;
  }
 
  #botao{
    background-color: #FF1168;   /*cor de fundo*/
    color: #ffffff; /*cor da letra*/
    font-weight: bold;
  }
 
</style>
</head>
<body>
<?php  
include 'menu.php';
include 'conexao.php';
?>
<div class="container" id="tamanhoContainer" style="margin-top: 40px">
  <h4>Formulário de cadastro</h4>
 
<form action="_inserir_produto.php" method="post" style="margin-top: 20px">
 
  <div class="form-group">
    <label>Nome Produto</label>
    <input type="text" class="form-control" name="nomeproduto" placeholder="Insira o Nome do Produto" autocomplete="off" required>
    
  </div>
  
  <div class="form-group">
    <label>Categoria</label>
  <select class="form-control" name="categoria">
      <?php
         
         $sql = "SELECT * FROM `categoria` order by desc_categoria";
         $busca = mysqli_query($conexao,$sql);
 
         while ($array = mysqli_fetch_array($busca)) {
            $id_categoria = $array['id_categoria'];
            $desc_categoria = $array['desc_categoria'];
    ?>
    <option value="<?php echo $id_categoria ?>"><?php echo $desc_categoria ?></option>
 
      <?php } ?>
 
  </select>
  </div>
 
<!--  <div class="form-group">
    <label>Quantidade</label>
    <input type="number" class="form-control" name="quantidade" placeholder="Insira a Quantidade do Produto">
    
  </div>-->
 
  <div class="form-group">
    <label>Fornecedor</label>
  <select class="form-control" name="fornecedor">
      <?php
         $sql = "SELECT * FROM fornecedores order by nome_fornecedor";
         $busca_fornecedor = mysqli_query($conexao,$sql);
 
         while ($array = mysqli_fetch_array($busca_fornecedor)) {
            $id_fornecedor= $array['id_fornecedor'];
            $nome_fornecedor = $array['nome_fornecedor'];
    ?>
    <option value="<?php echo $id_fornecedor ?>"><?php echo $nome_fornecedor ?></option>
      <?php } ?>
  </select>
  </div>
 
<div style="text-align: right;">
<button type="submit" id="botao" class="btn btn-primary">Cadastrar</button>
</div>
 
</form>
</div>
 
<!-- JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>