<!-- rel_produtos.php -->
<html>
<head>
  <title>Relatório de Produtos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
 
</head>
<body onLoad="self.print()">
<img src="images/logotipo.jpg" width="180px">
<h3>Lista de Produtos</h3>
<table class="table table-striped w-auto">
  <thead>
    <tr>
      <th scope="col">Nro Produto</th>
      <th scope="col">Nome Produto</th>
      <th scope="col">Categoria</th>
      <th scope="col">Fornecedor</th>
    </tr>
  </thead>
      <?php
         include 'conexao.php';
         $sql = "select * from estoque e INNER JOIN categoria c on e.categoria=c.id_categoria INNER JOIN fornecedores f on e.fornecedor=f.id_fornecedor order by e.nomeproduto";
         $busca = mysqli_query($conexao,$sql);
         $contador=0;
         while ($array = mysqli_fetch_array($busca)) {
            $id_estoque = $array['id_estoque'];
            $nomeproduto= $array['nomeproduto'];
            $desc_categoria  = $array['desc_categoria'];
            $quantidade = $array['quantidade'];
            $nome_fornecedor = $array['nome_fornecedor'];
            $contador++;
      ?>
      <tr>
      <td><?php echo $id_estoque ?></td>
      <td><?php echo $nomeproduto ?></td>
      <td><?php echo $desc_categoria ?></td>
       <td><?php echo $nome_fornecedor ?></td>
    
      </tr>
 
      <?php } ?>
</table>
<center>
<p>Total de produtos: <?php echo($contador); ?></p>
</center>


 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>