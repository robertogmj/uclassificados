<?php 

session_start();



$nomecliente = $_SESSION[cliente][NOME];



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

    <td class="cat_cat"><div align="center"><strong>Lista Geral de Clientes Cadastrados </strong></div></td>

  </tr>

  <tr>

    <td><table width="100%" border="0" cellspacing="2" cellpadding="0">

      <tr>

        <td width="8%" class="tarja"><strong>C&oacute;digo</strong></td>

        <td width="39%" align="center" class="tarja"><strong>Nome do Cliente</strong></td>

        <td width="26%" align="center" class="tarja"><strong>Tipo de Cliente</strong></td>

        <td width="14%" align="center" class="tarja"><strong>Pacote</strong></td>

        <td colspan="2" class="tarja"><div align="center"><strong>A&ccedil;&atilde;o</strong></div></td>

        </tr>

		

		<?php

		$sql = "SELECT * FROM cliente ORDER BY clitipo DESC";

		$qry = mysql_query($sql);

		while ($linha = mysql_fetch_array($qry)){	

		?>

      <tr>

        <td align="center" class="meio"><?php echo $linha[id_cliente]; ?></td>

        <td class="meio"><?php echo $linha[nome]; ?></td>

        <td class="meio"><?php echo $linha[clitipo]; ?></td>

        <td align="center" class="meio"><?php echo $linha[clipct]; ?></td>

        <td width="6%" align="center" class="meio"><a href="principal.php?link=32&amp;acao=Alterar&amp;id=<?php echo $linha[id_cliente]; ?>"><img src="imagens/alterar.gif" width="16" height="16" border="0" /></a></td>

        <td width="7%" align="center" class="meio"><a href="principal.php?link=32&amp;acao=Excluir&amp;id=<?php echo $linha[id_cliente]; ?>"><img src="imagens/excluir.gif" width="16" height="16" border="0" /></a></td>

      </tr>

	  <?php } ?>

      <tr>

        <td colspan="4">&nbsp;</td>

        <td colspan="2"><div align="right"><a href="principal.php?link=32"><img src="imagens/inserir.gif" width="55" height="16" border="0" /></a></div></td>

        </tr>

    </table></td>

  </tr>

  <tr>

    <td>&nbsp;</td>

  </tr>

</table>

</body>

</html>

