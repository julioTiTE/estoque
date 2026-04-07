<!-- lista_produtos.php -->
<html>
<head>
  <title>Listagem de Produtos</title>
 
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
 
<script src="https://kit.fontawesome.com/144f0dbd63.js" crossorigin="anonymous"></script>
</head>
<body>
<?php  
include 'menu.php'
?>
<div class="container" style="margin-top: 40px">
<h3>Lista de Produtos</h3>
<br>
<a class="btn btn-primary" style="color: #fff" href="inserir_produtos.php" role="button"><i class="fas fa-plus"></i>&nbsp;Incluir</a>
<br>
<table class="table">
  <thead>
    <tr>
      <th scope="col">Nro Produto</th>
      <th scope="col">Nome Produto</th>
      <th scope="col">Categoria</th>
      <th scope="col">Fornecedor</th>
      <th scope="col" colspan="2">Ação</th> 
    </tr>
  </thead>
    
      <?php
         include 'conexao.php';
         $sql = "select * from estoque e INNER JOIN categoria c on e.categoria=c.id_categoria INNER JOIN fornecedores f on e.fornecedor=f.id_fornecedor order by e.nomeproduto";
         $busca = mysqli_query($conexao,$sql);
 
         while ($array = mysqli_fetch_array($busca)) {
            $id_estoque = $array['id_estoque'];
            $nome_produto= $array['nomeproduto'];
            $desc_categoria  = $array['desc_categoria'];
            $nome_fornecedor = $array['nome_fornecedor'];  
        ?>
      <tr>
        <td><?php echo $id_estoque ?></td>
        <td><?php echo $nome_produto ?></td>
        <td><?php echo $desc_categoria ?></td>
        <td><?php echo $nome_fornecedor ?></td>
        
        <td><a class="btn btn-warning btn-sm" style="color: #fff" href="editar_produtos.php?id_estoque=<?php echo $id_estoque ?>" role="button"><i class="far fa-edit"></i>&nbsp;Editar</a></td>
        <td><a class="btn btn-danger btn-sm" style="color: #fff" href="_excluir_produtos.php?id_estoque=<?php echo $id_estoque ?>" role="button"><i class="far fa-trash-alt"></i>&nbsp;Excluir</a></td>      
      </tr>
      <?php } ?>
</table>
</div>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
 
</body>
</html>





