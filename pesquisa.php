<?php  
$txt_valor = $_POST["txt_valor"];
$txt_cat = $_POST["txt_cat"];


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><div class="detalhescats">Resultado da Pesquisa de Produto
        </div>
	    <?php  if ($txt_cat!="")
			$tem_categoria = " AND id_categoria=$txt_cat";
		
		$sql_geral = mysql_query("SELECT * FROM produto WHERE produto LIKE '%$txt_valor%' $tem_categoria order by id_produto Desc");
	  
	  $qtde_produtos = mysql_num_rows($sql_geral);
	  $i =0;
	  ?>
	   <div class="detalhescats"> 
	    <img src="imagens/barra.gif" width="100%" height="5" />
	    foram encontrados <?php echo $qtde_produtos ?> produto(s) com a palavra: 
	    <?php echo $txt_valor ?>
        </div>
        <img src="imagens/barra.gif" width="100%" height="5" />	    
    </p>
	<?php  if ($qtde_produtos == 0 ){ ?>
	<div class="detalhescats">
    <p align="center">	Nenhum produto foi encontrado em nosso banco de dados   </p>
	</div>
    <img src="imagens/barra.gif" width="100%" height="5" />
	<?php } else { ?>
    <table width="100%" border="0" cellspacing="0" cellpadding="4">
      <tr>
        <?php  while ($i < $qtde_produtos)
			{
			?>
        <td width="50%" align ="center"><table width="100%" style="border-bottom:1px #CCCCCC dotted; border-right:1px #CCCCCC dotted;" cellspacing="0" cellpadding="2">
            <tr>
              <td colspan="2"><?php  echo "<img src =admin/fotos/".@mysql_result($sql_geral,$i,foto)." border =0 width=200 height=200 align=left>"; ?> <b>
                  <p class="detalhestitles"><?php  echo @mysql_result($sql_geral,$i,produto); ?></p><br />
                    <div class="detalhesdescricao">pre&ccedil;o: R$ <?php  echo @mysql_result($sql_geral,$i,preco); ?></div><br />
                    <br />
                  </p>                </td>
            </tr>
            <tr>
              <td colspan="2"><form id="form1" name="form1" method="post" action="index.php?link=6">
                <label>
                <input name="txt_produto" type="hidden" id="txt_produto" value = "<?php  echo @mysql_result($sql_geral,$i,produto); ?>" />
                <input name="txt_preco" type="hidden" id="txt_preco" value = "<?php  echo @mysql_result($sql_geral,$i,preco); ?>" />
                <input name="txt_qtde" type="hidden" id="txt_qtde" value = "1" />
                <input type="hidden" name="id_produto" value = "<?php  echo @mysql_result($sql_geral,$i,id_produto); ?>"/>
                </label>
                <label></label>
                <input name="funcao" type="hidden" id="funcao" value="INSERIR" />
              </form>
                <div align="right"><a href="index.php?link=10&amp;id=<?php echo @mysql_result($sql_geral,$i,id_produto) ?>"><img src="imagens/detalhes.gif" border="0" /></a></div></td>
            </tr>
        </table></td>
        <?php  $i++;
		if ($i%2==0)
		  echo "</tr>";
		   } ?>
      </tr>
    </table>
	<?php } ?>   </td>
  </tr>
</table>
<p>&nbsp;</p>
</body>
</html>
