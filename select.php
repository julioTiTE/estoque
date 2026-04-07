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