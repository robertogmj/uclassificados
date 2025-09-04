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
    
  </tr>
  <tr>
    
  </tr>
  <tr>
    <td><table width="100%" border="0" cellspacing="2" cellpadding="0">
      <tr>
        <td height="26" colspan="4" class="cat_cat"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="39%" height="24"><div align="center" class="style1"><strong>Categorias </strong></div>
              <div align="center" class="style1"></div>              </td>
            <td width="50%"><div align="center" class="style1"><strong>Subategorias</strong></div>
              <div align="center" class="style1"></div></td>
            <td width="11%" align="center"><strong class="style1">A&ccedil;&atilde;o</strong></td>
            </tr>
        </table></td>
        </tr>
      <tr>
        <td colspan="4"></td>
        </tr>
      <?php  	
	  		$sql = "select c.*, s.* from categoria c, subcategoria s where c.id_categoria = s.id_categoria order by c.categoria";
	   		$resultado= mysql_query($sql);
			while ($coluna = mysql_fetch_array($resultado)) { ?>
      <tr>
        <td width="46%" class="cat"><?php echo $coluna[categoria] ?> </td>
        <td width="45%" class="cat"><?php echo $coluna[subcategoria] ?></td>
        <td width="4%" class="estilo_L"><a href="principal.php?link=5&amp;acao=Alterar&amp;id= <?php echo $coluna[id_subcategoria] ; ?> " > <img src="imagens/alterar.gif" alt="editar" width="25" height="25" border = "0" /> </a></td>
        <td width="5%" align="center" class="estilo_L"><a href ="principal.php?link=5&amp;acao=Excluir&amp;id=<?php echo $coluna[id_subcategoria] ; ?>"> <img src="imagens/excluir.gif" alt="excluir" width="16" height="16" border = "0" /></a></td>
      </tr>
      <?php } ?>
      <tr>
        <td colspan="3"><div align="right"> <a href="principal.php?link=5"></a></div></td>
        <td class="estilo_L"><a href="principal.php?link=5"><img src="imagens/inserir.gif" alt="inserir" width="55" height="16" border = "0"/></a></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
