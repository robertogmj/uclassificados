<?php 
session_start();
?>
<div id="box_buscar">
<div id="form_buscar">
					<form action="index.php?link=3" method="post" name="form1" class="style1" id="form1">
                      <label>
                      <input name="txt_valor" type="text" id="txt_valor" size="20" />
                      </label>
                    <br />
                      <label>
                      <select name="txt_cat" id="txt_cat">
                        <option value =""> Todas as categorias </option>
                        <?php  
			    $sql =  mysql_query("SELECT * FROM categoria ORDER BY categoria");
				while ($coluna = mysql_fetch_array($sql)) { ?>
                        <option value="<?php  echo $coluna[id_categoria] ?>"<?php  if ($coluna[id_categoria]==$txt_cat) echo "selected"; ?>>
                          <?php  echo $coluna[categoria]; ?>
                        </option>
                        <?php  } ?>
                      </select>
                      <br />
                      <input type="image" name="imageField" src="imagens/PESQUIZAR_2.gif" />
                      </label>
                      <br />
                  </div>
                  </form>
</div>                  
<div id="div_cabecalho"></div>
<div id="menubase">
	<div id="menuhorizontal">
    <ul id="menu">
       <li><a href="index.php?link=1">Pagina Inicial</a></li>
       <li><a href="index.php?link=4">Meu Cadastro</a></li>
       <li><a href="index.php?link=22">Como Funciona?</a></li>
       <li><a href="index.php?link=7">Fale Conosco</a></li>     
       <li><a href="admin/principal.php?link=1">Painel de Controle</a></li>
	</ul></div></div>
<div id="barra_topo">
	<?php 
	if (!isset($_SESSION[cliente][NOME])) 
	{	
		echo "Usuario nao logado "; 
	}
	else 
	{
	    echo "Seja bem vindo: " .$_SESSION[cliente][NOME]; 
	}	
		?>
        
          -  Data: <?php $dia_da_semana = array("domingo", "segunda", "ter&ccedil;a", "quarta", "quinta", "sexta", "s&aacute;bado");$num_dia = date(w); $dia_extenso = $dia_da_semana[$num_dia]; echo $dia_extenso." ,".date("d/m/Y");?> hora: <?php echo date("H:i"); ?> - IP: <?php echo getenv("REMOTE_ADDR");	?>
<div id="logout" style="float:right;"><a href="index.php?link=18">Sair</a></div>
</div>

