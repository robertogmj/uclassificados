<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="cat_cat"><div align="center"><strong>Lista de Perguntas para enquete </strong></div></td>
  </tr>
  <tr>
    <td><table width="100%" border="0" cellspacing="2" cellpadding="2">
      <tr class="tarja">
        <td width="8%"><strong>C&oacute;digo</strong></td>
        <td width="42%"><strong>Pergunta</strong></td>
        <td width="24%" align="center"><strong>Total de votos</strong> </td>
        <td width="13%" align="center"><strong>Ativo</strong></td>
        <td colspan="2"><div align="center"><strong>A&ccedil;&atilde;o</strong></div></td>
        </tr>
		
		<?php 
			$sql = "SELECT * FROM pergunta";
			$qry = mysql_query($sql);
			while ($linha = mysql_fetch_array($qry)){	
		?>
      <tr class="meio">
        <td class="meio"><?php echo $linha[id_pergunta]; ?></td>
        <td class="meio"><a href="principal.php?link=23&amp;id_pergunta=<?php echo $linha[id_pergunta]; ?>"><?php echo $linha[pergunta]; ?></a></td>
        <td class="meio"><?php echo $linha[totalgeral]; ?></td>
        <td class="meio"><?php echo $linha[ativo]; ?></td>
        <td width="4%"><a href="principal.php?link=21&amp;acao=Alterar&amp;id=<?php echo $linha[id_pergunta]; ?>"><img src="imagens/alterar.gif" width="16" height="16" border="0" /></a></td>
        <td width="9%" class="meio"><a href="principal.php?link=21&amp;acao=Excluir&amp;id=<?php echo $linha[id_pergunta]; ?>"><img src="imagens/excluir.gif" width="16" height="16" border="0" /></a></td>
      </tr>
	  <?php } ?>
      <tr>
        <td colspan="4">&nbsp;</td>
        <td colspan="2"><div align="right"><a href="principal.php?link=21"><img src="imagens/inserir.gif" width="55" height="16" border="0" /></a></div></td>
        </tr>
    </table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
