<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link href="estilo.css" rel="stylesheet" type="text/css" />
</head>

<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="cat_cat"><div align="center"><strong>Lista de Banner </strong></div></td>
  </tr>
  <tr>
    <td><table width="100%" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td width="8%" class="tarja"><strong>C&oacute;digo</strong></td>
        <td width="39%" class="tarja"><strong>Banner</strong></td>
        <td width="35%" class="tarja">Anunciante</td>
        <td width="5%" class="tarja">Ativo</td>
        <td colspan="2" class="tarja"><div align="center"><strong>A&ccedil;&atilde;o</strong></div></td>
        </tr>
		
		<?php 
			$sql = "SELECT * FROM banner";
			$qry = mysql_query($sql);
			while ($linha = mysql_fetch_array($qry)){	
		?>
      <tr>
        <td class="meio"><?php echo $linha[id_banner]; ?></td>
        <td class="meio"><?php echo $linha[nomearquivo]; ?></td>
        <td class="meio"><?php echo $linha[descricao]; ?></td>
        <td class="meio"><?php echo $linha[ativo]; ?></td>
        <td width="4%" class="meio"><a href="principal.php?link=25&amp;acao=Alterar&amp;id=<?php echo $linha[id_banner]; ?>"><img src="imagens/alterar.gif" width="16" height="16" border="0" /></a></td>
        <td width="9%" class="meio"><a href="principal.php?link=25&amp;acao=Excluir&amp;id=<?php echo $linha[id_banner]; ?>"><img src="imagens/excluir.gif" width="16" height="16" border="0" /></a></td>
      </tr>
	  <?php } ?>
      <tr>
        <td colspan="4">&nbsp;</td>
        <td colspan="2"><div align="right"><a href="principal.php?link=25"><img src="imagens/inserir.gif" width="55" height="16" border="0" /></a></div></td>
        </tr>
    </table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
