<?php
	
	$pagina = $_GET["pagina"];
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
	font-size: 14px;
	color:#FFFFFF;
}
-->
</style>
<link href="estilo.css" rel="stylesheet" type="text/css" />
</head>

<body>
<table width="99%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><div align="center" class="style1">lista de produtos </div></td>
  </tr>
  <tr>
    <td><table width="99%" border="0" cellspacing="2" cellpadding="0">
      <tr>
        <td colspan="5" background="imagens/img_cat.gif"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td height="26"><div align="center" class="style1"><strong>Categorias/subcategoria </strong></div>
              <div align="center"></div>              </td>
            <td><div align="center" class="style1"><strong>Produto</strong></div>
              <div align="center"></div></td>
            <td align="center"><span class="style1">pre&ccedil;o </span>
              <div align="center"></div></td>
            <td align="center"><strong class="style1">A&ccedil;&atilde;o</strong></td>
          </tr>
        </table></td>
        </tr>
      <?php  	
	  		
	if ($pagina =="")
	{
		$pagina = 1;
	}
	
	$maximo = 5;
	$inicio = ($pagina * $maximo) - $maximo;


			$sql = "select p.*, c.*, s.* from produtos p, lj_categorias c, lj_subcategorias s where p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria and promocao = 'S'order by p.produto LIMIT $inicio, $maximo";
	   		$resultado= mysql_query($sql);
			while ($coluna = mysql_fetch_array($resultado)) { ?>
      <tr>
        <td width="35%" class="meio"><?php echo $coluna[categoria]?> /<?php echo $coluna[subcategoria]?> </td>
        <td width="35%" class="meio"><?php echo $coluna[produto] ?></td>        
        <td width="7%" class="meio"><?php echo $coluna[preco] ?></td>
        <td width="4%" align="center" class="estilo_L"><a href="principal.php?link=11&amp;acao=Alterar&amp;id=<?php echo $coluna[id_produto] ; ?> " > <img src="imagens/alterar.gif" width="25" height="25" border = "0" /> </a></td>
        <td width="5%" align="center" class="estilo_L"><a href ="principal.php?link=11&amp;acao=Excluir&amp;id=<?php echo $coluna[id_produto] ; ?>"> <img src="imagens/excluir.gif" width="16" height="16" border = "0" /></a></td>
      </tr>
      <?php } ?>
      <tr>
        <td colspan="6"><div align="right"> <a href="principal.php?link=11"><img src="imagens/inserir.gif" width="55" height="16" border = "0"/></a>/</div></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><?php	
			$sql_quant = mysql_query("select p.*, c.*, s.* from produtos p, lj_categorias c, lj_subcategorias s where p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria and promocao = 'S'");
			$total =mysql_num_rows($sql_quant);
			$qtde_paginas = number_format($total/$maximo);
			$qtde_links_por_pagina = 3;
			
			echo "<span class=paginacao><a href ='principal.php?link=10&pagina=1'> primeira p&aacute;gina </a> </span>";
			
			//pega as p&aacute;ginas anteriores &agrave; pagina atual	
			
			$i =$pagina - $qtde_links_por_pagina;		
			while($i <= $pagina - 1)
			{
				if($i > 0 )
				{
					echo "<span class=paginacao><a href ='principal.php?link=10&pagina=$i'> $i </span></a>";
				}
				$i++;
			}
			
			echo "<span class=paginacao2> $pagina</span> ";
			
			//pega as p&aacute;ginas posteriores &agrave; p&aacute;gina atual
			
			$i=$pagina + 1;						
			while($i <= $pagina + $qtde_links_por_pagina)
			{
				if($i< $qtde_paginas)
				{
					echo "<span class=paginacao> <a href ='principal.php?link=10&pagina=$i'> $i </span></a>";
				}
				
				$i++;
			
			}
			
			
			echo "<span class=paginacao><a href ='principal.php?link=10&pagina=$qtde_paginas'> &uacute;ltima p&aacute;gina </span> </a>";
			
	
	?></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
