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
    <td><div align="center" class="style1">lista de Administradores </div></td>
  </tr>
  <tr>
    <td><hr size="1" color="#006699"/></td>
  </tr>
  <tr>
    <td><table width="100%" border="0" cellspacing="2" cellpadding="0">
      <tr>
        <td width="31%" class="style1"><div align="center"><strong>Nome</strong></div></td>
        <td width="26%" class="style1"><div align="center"><strong>Email</strong></div></td>
        <td width="23%" class="style1"><div align="center"><strong>Login</strong></div></td>
        <td width="13%" class="style1">Senha</td>
        <td colspan="2" class="style1"><div align="center">A&ccedil;&atilde;o</div></td>
      </tr>
      <?php $sql = mysql_query("select * from administracao");
			  while ($coluna = mysql_fetch_array($sql)) { ?>
      <tr>
        <td class="cat"><?php echo $coluna[nome] ?> </td>
        <td class="cat"><?php echo $coluna[email] ?></td>
        <td class="cat"><?php echo $coluna[login] ?></td>
        <td class="cat"><?php echo $coluna[senha] ?></td>
        <td width="2%" class="estilo_L"><a href="principal.php?link=7&amp;acao=Alterar&amp;id= <?php echo $coluna[id_adm] ; ?> " > <img src="imagens/alterar.gif" width="16" height="16" border = "0" /> </a></td>
        <td width="5%" align="center" class="estilo_L"><a href ="principal.php?link=7&amp;acao=Excluir&amp;id=<?php echo $coluna[id_adm] ; ?>"> <img src="imagens/excluir.gif" width="16" height="16" border = "0" /></a></td>
      </tr>
      <?php } ?>
      <tr>
        <td colspan="5"><div align="right"> <a href="principal.php?link=7"></a></div></td>
        <td class="estilo_L"><a href="principal.php?link=7"><img src="imagens/inserir.gif" width="55" height="16" border = "0"/></a></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
