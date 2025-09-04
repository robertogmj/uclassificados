<?php
		$pagina = $_GET["pagina"];
		$data1 	= $_POST[txt_datainicial];
    	$data2 	= $_POST[txt_datafinal];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<style type="text/css">
<!--
.style1 {
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	font-size: 16px;
}
-->
</style>
<link href="estilo.css" rel="stylesheet" type="text/css" />
</head>

<body>
<table width="99%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td><form id="form1" name="form1" method="post" action="principal.php?link=22">
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td>&nbsp;</td>
                <td>Inicio</td>
                <td><label>
                  <input name="txt_datainicial" type="text" id="txt_datainicial" value="<?php  if ($data1!= ""){echo $data1; } ?> " />
                </label></td>
                <td>fim</td>
                <td><label>
                  <input name="txt_datafinal" type="text" id="txt_datafinal" value="<?php  if ($data2!= ""){echo $data2; } ?> " />
                </label></td>
                <td><label>
                  <input name="txt_Buscar" type="submit" id="txt_Buscar" value="Buscar" />
                </label></td>
              </tr>
            </table>
                    </form>
          </td>
          </tr>
      </table>
      <br />
      lista de produtos  </td>
  </tr>
  <tr>
    <td><table width="99%" border="1" cellspacing="0" cellpadding="0">
      <tr>
        <td width="5%"><div align="center"><strong>N. Pedido </strong></div></td>
        <td width="16%"><div align="center"><strong>Data</strong></div></td>
        
        <td width="36%">Cliente</td>
        <td width="23%">Status</td>
        <td width="9%">Total</td>
        <td colspan="2"><div align="center"><strong>A&ccedil;&atilde;o</strong></div></td>
      </tr>
      <?php  	
	  		
	if ($pagina =="")
	{
		$pagina = 1;
	}
	
	$maximo = 5;
	$inicio = ($pagina * $maximo) - $maximo;
	$data1 = databr($_POST[txt_datainicial],1);
    $data2 = databr($_POST[txt_datafinal],1);
	


			$sql = "select p.*, c.*, s.* from pedido p, cliente c, status s where p.id_cliente = c.id_cliente AND p.id_status=s.id_status AND p.data_pedido >= '$data1' and p.data_pedido <= '$data2' LIMIT $inicio, $maximo";
			
			//echo $sql;
	   		$resultado= mysql_query($sql);
			while ($coluna = mysql_fetch_array($resultado)) { ?>
      <tr>
        <td><?php echo $coluna[id_pedido]?> </td>
        <td><?php echo $coluna[data_pedido] ?></td>        
        <td><?php echo $coluna[nome] ?></td>
        <td><?php echo $coluna[status] ?></td>
        <td><?php echo $coluna[total_pedido] ?></td>
        <td width="5%"><a href="principal.php?link=19&amp;acao=Alterar&amp;id=<?php echo $coluna[id_pedido] ; ?> " > <img src="imagens/alterar.gif" width="16" height="16" border = "0" /> </a></td>
        <td width="6%"><a href ="principal.php?link=19&amp;acao=Excluir&amp;id=<?php echo $coluna[id_pedido] ; ?>"> <img src="imagens/excluir.gif" width="16" height="16" border = "0" /></a></td>
      </tr>
      <?php } ?>
      <tr>
        <td colspan="8"><div align="right"> <a href="principal.php?link=11"><img src="imagens/inserir.gif" width="55" height="16" border = "0"/></a>/</div></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td>	<?php	
			$sql_quant = mysql_query("select p.*, c.*, s.* from pedido p, cliente c, status s where p.id_cliente = c.id_cliente AND p.id_status=s.id_status");
			$total =mysql_num_rows($sql_quant);
			$qtde_paginas = number_format($total/$maximo);
			$qtde_links_por_pagina = 3;
			
			echo "<span class=paginacao><a href ='principal.php?link=19&pagina=1'> primeira página </a> </span>";
			
			//pega as páginas anteriores à pagina atual	
			
			$i =$pagina - $qtde_links_por_pagina;		
			while($i <= $pagina - 1)
			{
				if($i > 0 )
				{
					echo "<span class=paginacao><a href ='principal.php?link=19&pagina=$i'> $i </span></a>";
				}
				$i++;
			}
			
			echo "<span class=paginacao2> $pagina</span> ";
			
			//pega as páginas posteriores à página atual
			
			$i=$pagina + 1;						
			while($i <= $pagina + $qtde_links_por_pagina)
			{
				if($i< $qtde_paginas)
				{
					echo "<span class=paginacao> <a href ='principal.php?link=19&pagina=$i'> $i </span></a>";
				}
				
				$i++;
			
			}
			
			
			echo "<span class=paginacao><a href ='principal.php?link=19&pagina=$qtde_paginas'> última página </span> </a>";
			
	
	?>
	</td>
  </tr>
</table>
</body>
</html>
