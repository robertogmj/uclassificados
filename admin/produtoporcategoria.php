<?php
	
		//$pagina 	= $_GET["pagina"];	
		//$frm		= $_POST["frm"];
	
		$txt_cat		= $_POST["txt_cat"];	
		//$consultando = $_POST["consultando"];		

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
<style type="text/css">
<!--
.style2 {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 16px;
	font-weight: bold;
}
-->
</style>
</head>

<body>
<table width="99%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="100%" class="tarja2"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td><form id="form1" name="form1" method="post" action="principal.php?link=14">
                <table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td width="42%"><div align="right"><strong>Selecione uma categoria&nbsp;</strong>&nbsp; </div></td>
                    <td width="19%"><select name="txt_cat" id="txt_cat">
                        <option value=""> Todas as categorias </option>
                        <?php 
					$sql = "SELECT * FROM lj_categorias";					
					$qry = mysql_query($sql);
					while ($linha = mysql_fetch_array($qry))
					{?>
                        <option value="<?php  echo $linha[id_categoria] ?>">
                        <?php  echo $linha[categoria]; ?>
                        <?php } ?>
                        </option>
                      </select>
                    </td>
                    <td width="39%"><input type="submit" name="Submit" value="Buscar" />
                        <input name="consultando" type="hidden" id="consultando" value="S" />
                        <input name="frm" type="hidden" id="frm" value="S" /></td>
                  </tr>
                </table>
            </form></td>
          </tr>
        </table>
          <br /></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td><table width="100%" border="0" cellspacing="2" cellpadding="0">
      <tr>
        <td colspan="5"><br />
          <span class="tarja">
          <?php 			
			if ($txt_cat=="")
			{
				$sql_categoria = "SELECT * FROM lj_categorias WHERE id_categoria IN (SELECT id_subcategoria FROM produtos)"; //seleciona as categorias		
			}
			else
			{
				$sql_categoria = "SELECT * FROM lj_categorias WHERE id_categoria = '$txt_cat'"; //seleciona as categorias					
			}
			
			$qry = mysql_query($sql_categoria);
			while($coluna_cat = mysql_fetch_array($qry)) 
			{ 
			 	echo "<b>Categoria: <b>".$coluna_cat[categoria]."<br>"; 
				$id_cat=$coluna_cat[id_categoria];
				
			?>
			</span></td>
        </tr>
      <tr>
       
      </tr>
      <tr>
        <td colspan="5" class="style1" background="imagens/img_cat.gif"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="42%" height="23"><div align="center"><strong>Subcategoria </strong></div>
              <div align="center"></div>
              </td>
            <td width="28%"><div align="center"><strong>Produto</strong></div>
              <div align="center"></div></td>
            <td width="19%" align="center">pre&ccedil;o
              <div align="center"></div></td>
            <td width="11%" align="center"><strong>A&ccedil;&atilde;o</strong></td>
          </tr>
        </table></td>
        </tr>
      <tr>
        
        </tr>
  <?php $sql = "select p.*, c.*, s.* from produtos p, lj_categorias c, lj_subcategorias s where p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria and p.id_categoria = '$id_cat' order by p.produto ";			
	   		$resultado= mysql_query($sql);
			while ($coluna = mysql_fetch_array($resultado)) { ?>
      <tr>
        <td width="30%" class="cat"><?php echo $coluna[subcategoria]?> </td>
        <td width="45%" class="cat"><?php echo $coluna[produto] ?></td>        
        <td width="10%" align="center" class="cat"><?php echo $coluna[preco] ?></td>
        <td width="7%" align="center" class="estilo_L"><a href="principal.php?link=11&amp;acao=Alterar&amp;id=<?php echo $coluna[id_produto] ; ?> " > <img src="imagens/alterar.gif" width="16" height="16" border = "0" /> </a></td>
        <td width="8%" align="center" class="estilo_L"><a href ="principal.php?link=11&amp;acao=Excluir&amp;id=<?php echo $coluna[id_produto] ; ?>"> <img src="imagens/excluir.gif" width="16" height="16" border = "0" /></a></td>
      </tr>
      <?php } ?>
      <tr>
        <td colspan="6"> 
          <?php	}?></td>
      </tr>
	  
      <tr>
        <td colspan="5"><div align="right"><a href="principal.php?link=11"></a><a href="principal.php?link=11"><img src="imagens/inserir.gif" width="55" height="16" border = "0"/></a></div></td>
      </tr>
      <tr>
        <td colspan="5">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="5">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="5">&nbsp;</td>
      </tr>
	  
    </table></td>
  </tr>
</table>
</body>
</html>
