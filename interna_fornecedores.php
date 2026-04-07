<?php
//  editar_categorias.php
include 'conexao.php';
$id_fornecedor = $_GET['id_fornecedor'];
?>

<html>
<head>
    <title>Editar fornecedores</title>
</head>
<body>
<form action="_editar_fornecedores.php" method="post">
    <?php
	$sql = "SELECT * FROM fornecedores WHERE id_fornecedor = $id_fornecedor";
    $buscar = mysqli_query($conexao,$sql); // Consultamos a categoria desejada
    while ($array = mysqli_fetch_array($buscar)) { 
        $id_fornecedor	 = $array['id_fornecedor'];
        $nome_fornecedor = $array['nome_fornecedor'];
        $cpf_cnpj	 = $array['cpf_cnpj'];
        $cep	 = $array['cep'];
        $logradouro	 = $array['logradouro'];
        $numero	 = $array['numero'];
        $complemento	 = $array['complemento'];
        $bairro	 = $array['bairro'];
        $cidade	 = $array['cidade'];
        $uf	 = $array['uf'];

        ?>
            <label>nome_fornecedor</label>
            <p><?php echo $nome_fornecedor ?></p>

            <label>cpf_cnpj</label>
            <p><?php echo $cpf_cnpj ?></p>

            <label>cep</label>
            <p><?php echo $cep ?></p>

            <label>logradouro</label>
            <p><?php echo $logradouro ?></p>

            <label>numero</label>
            <p><?php echo $numero ?></p>

            <label>complemento</label>
            <p><?php echo $complemento ?></p>

            <label>bairro</label>
            <p><?php echo $bairro ?></p>

            <label>cidade</label>
            <p><?php echo $cidade ?></p>

            <label>uf</label>
            <p><?php echo $uf ?></p>

            <a href="lista_fornecedores.php">Voltar</a>
            
          <!-- <input type="hidden" name="id_fornecedor" value="<?php echo $id_fornecedor ?>">
          <label>Descrição</label>
          <input type="text" name="nome_fornecedor" value="<?php echo $nome_fornecedor ?>"> 
          <input type="text" name="cpf_cnpj" value="<?php echo $cpf_cnpj ?>">
          <input type="text" name="cep" value="<?php echo $cep ?>">
          <input type="text" name="logradouro" value="<?php echo $logradouro ?>">
          <input type="text" name="numero" value="<?php echo $numero ?>">
          <input type="text" name="complemento" value="<?php echo $complemento ?>">
          <input type="text" name="bairro" value="<?php echo $bairro ?>">
          <input type="text" name="cidade" value="<?php echo $cidade ?>">
          <input type="text" name="uf" value="<?php echo $uf ?>"> 

          <button type="submit" id="botao">Atualizar</button> -->

   <?php  
    }?>
 
</form>
</body>
</html>