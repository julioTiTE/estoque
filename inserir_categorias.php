<!-- inserir_categorias.php -->
<html>
<head>
   <title>Inclusão de Categorias</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">    
</head>
<body>
   <form action="_inserir_categoria.php" method="post">
   <!--label será o titulo do input  --> 
   <label>Descrição: </label> 
   <input type="text" name="desc_categoria" placeholder="Descrição" class="form-control" required> 

   <div style="text-align: right;"> <!-- css para alinhar a direita -->
       <button type="submit" id="botao" class="btn btn-primary">Cadastrar</button>
   </div>
   </form>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</html>
