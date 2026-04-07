<?php
//  editar_categorias.php
include 'conexao.php';
$id_categoria = $_GET['id_categoria'];
?>

<html>
<head>
    <title>Edição da Categoria</title>
</head>
<body>
<form action="_editar_categorias.php" method="post">
    <?php
	$sql = "SELECT * FROM categoria WHERE id_categoria = $id_categoria";
    $buscar = mysqli_query($conexao,$sql); // Consultamos a categoria desejada
    while ($array = mysqli_fetch_array($buscar)) { 
        $id_categoria	 = $array['id_categoria'];
        $desc_categoria	 = $array['desc_categoria'];
        ?>
          <input type="hidden" name="id_categoria" value="<?php echo $id_categoria ?>">
          <label>Descrição</label>
          <input type="text" name="desc_categoria" value="<?php echo $desc_categoria ?>"> 
          <button type="submit" id="botao">Atualizar</button>

   <?php  
    }?>
 
</form>
</body>
</html>