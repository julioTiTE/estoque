<html>
<head>
  <title>Lista de Forncedores</title>
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.1/css/bootstrap.min.css">
</head>
<body>
<?php  
include 'menu.php';
?>
<div class="container">
<h3>Lista de Categorias</h3>
<br>
<a class="btn btn-primary"  href="inserir_fornecedores.php" role="button">Incluir</a>
<br>
<table class="table">
  <thead>
    <tr>
      <th>ID. Fornecedor</th>
      <th>Nome</th>
      <th>Editar</th>
    </tr>
  </thead>
    <tbody>
      <?php
         include 'conexao.php';
         $sql = "SELECT * FROM fornecedores order by nome_fornecedor";
         $busca = mysqli_query($conexao,$sql);
 
         while ($array = mysqli_fetch_array($busca)) {
            $id_fornecedor = $array['id_fornecedor'];
            $nome_fornecedor = $array['nome_fornecedor'];
      ?>
      <tr>
      <td><?php echo $id_fornecedor ?></td>
      <td>
    
    
      <a href="interna_fornecedores.php?id_fornecedor=<?php echo $id_fornecedor ?>"><?php echo $nome_fornecedor ?></a>
    </td>
      <td><a class="btn btn-primary btn-sm" href="editar_fornecedores.php?id_fornecedor=<?php echo $id_fornecedor ?>" role="button">Editar</a></td>
      </tr>
      <?php } ?>
      </tbody>
</table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>