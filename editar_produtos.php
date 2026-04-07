<?php
// editar_produto.php
include 'conexao.php';
$id = $_GET['id_estoque'];
?>

 

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Formulário de Cadastro</title>

 

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

 

</head>
<body>
<?php  
include 'menu.php';
?>
<div class="container">
    <h4>Formulário de cadastro</h4>

 

<form action="_editar_produtos.php" method="post">
    <?php
    $sql = "SELECT * FROM estoque WHERE id_estoque = $id";
    $buscar = mysqli_query($conexao,$sql);

 

    while ($array = mysqli_fetch_array($buscar)) {

 

            $id_estoque = $array['id_estoque'];
            $nomeproduto= $array['nomeproduto'];
            $categoria  = $array['categoria'];
            $fornecedor = $array['fornecedor'];

 

     ?>
  <div class="form-group">
    <input type="hidden" name="id_estoque" id="id_estoque value="<?php echo $id_estoque ?>" >
  </div>

 

  <div class="form-group">
    <label>Nome Produto</label>
    <input type="text" class="form-control" name="nomeproduto" value="<?php echo $nomeproduto ?>">
    
  </div>

 

  <div class="form-group">
      <label>Categoria</label>

 

    <select class="form-control" name="categoria">
      <?php
         
         $sql = "SELECT * FROM categoria order by desc_categoria";
         $busca = mysqli_query($conexao,$sql);

 

         while ($array = mysqli_fetch_array($busca)) {
            $id_categoria = $array['id_categoria'];
            $desc_categoria = $array['desc_categoria'];
    ?>
           <option value="<?php echo $id_categoria ?>" <?=($id_categoria == $categoria)?'selected':''?>><?php echo $desc_categoria ?></option>
  
      <?php } ?>

 

    </select>
  </div>
  <div class="form-group">
      <label>Fornecedor</label>
    <select class="form-control" name="fornecedor">
      <?php
         $sql = "SELECT * FROM fornecedores order by nome_fornecedor";
         $busca_fornecedor = mysqli_query($conexao,$sql);
         while ($array = mysqli_fetch_array($busca_fornecedor)) {
            $id_fornecedor = $array['id_fornecedor'];
            $nome_fornecedor = $array['nome_fornecedor'];
    ?>
           <option value="<?php echo $id_fornecedor ?>" <?=($id_fornecedor == $fornecedor)?'selected':''?> ><?php echo $nome_fornecedor ?></option>
      <?php } ?>
    </select>
  </div>
<div style="text-align: right;">
<button type="submit" id="botao" class="btn btn-small">Atualizar</button>
</div>

 


</form>
<?php } ?>
</div>

 


<!-- JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>