<html>
<head>
  <title>Lista de Categorias</title>
  <!-- CSS only -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.1/css/bootstrap.min.css">
 
</head>
<body>
<?php  
include 'menu.php';
?>
<div class="container">
<h3>Lista de Categorias</h3>
<br>
<a class="btn btn-primary"  href="inserir_categorias.php" role="button"><i class="fas fa-plus"></i>&nbsp;Incluir</a>
<br>
<table class="table">
  <thead>
    <tr>
      <th>ID. Categoria</th>
      <th>Descricao</th>
      <th>Ação</th>
    </tr>
  </thead>
    <tbody>
      <?php
         include 'conexao.php';
         $sql = "SELECT * FROM `categoria`";
         $busca = mysqli_query($conexao,$sql);
 
         while ($array = mysqli_fetch_array($busca)) {
            $id_categoria = $array['id_categoria'];
            $desc_categoria = $array['desc_categoria'];
 
 
         
      ?>
      <tr>
      <td><?php echo $id_categoria ?></td>
      <td><?php echo $desc_categoria ?></td>
  
      <td><a class="btn btn-primary btn-sm" style="color: #fff" href="editar_categorias.php?id_categoria=<?php echo $id_categoria ?>" role="button"><i class="far fa-edit"></i>&nbsp;Editar</a></td>
     
      </tr>
 
      <?php } ?>
      </tbody>
 
</table>
 
</div>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
 
</body>
</html>