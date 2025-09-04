<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link href="estilo.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
.style1 {
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	color: #FFFFFF;
	font-size: 16px;
}
-->
</style>
</head>

<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td height="23" background="imagens/img_cat.gif"><div align="center" class="style1">Lista de Vendas realizadas hoje </div></td>
  </tr>
  <tr>
    <td><table width="100%" cellspacing="2" cellpadding="0">
      <tr class="meio">
        <td width="14%" class="paginacao"><strong>N&ordm; Pedido </strong></td>
        <td width="17%" class="paginacao"><strong>Data</strong></td>
        <td width="33%" class="paginacao"><strong>Cliente</strong></td>
        <td width="14%" class="paginacao"><strong>Status</strong></td>
        <td width="8%" class="paginacao"><strong>Total</strong></td>
        <td colspan="3" class="paginacao"><div align="center"><strong>A&ccedil;&atilde;o</strong></div></td>
        </tr>
		
		<?php 
			$sql = "SELECT p.*, c.*, s.* FROM pedido p, cliente c, status s WHERE p.id_cliente = c.id_cliente and p.id_status = s.id_status and data_pedido = current_date ORDER BY p.id_pedido";
			//echo $sql;
			$qry = mysql_query($sql);
			while ($linha = mysql_fetch_array($qry)){
			$id_pedido = $linha[id_pedido];
			$id_cliente = $linha[id_cliente]	
		?>
      <tr>
        <td align="center" class="meio"><?php echo $linha[id_pedido]; ?></td>
        <td align="center" class="meio"><?php echo $linha[data_pedido] ?></td>
        <td class="meio"><?php echo $linha[cliente]; ?></td>
        <td class="meio"><?php echo $linha[status]; ?></td>
        <td align="center" class="meio"><?php echo $linha[total_pedido]; ?></td>
        <td width="4%" align="center" class="meio"><a href="principal.php?link=15&amp;acao=Alterar&amp;id=<?php echo $linha[id_pedido]; ?>"><img src="imagens/alterar.gif" width="25" height="25" border="0" /></a></td>
        <td width="4%" align="center" class="meio"><a href="principal.php?link=15&amp;acao=Excluir&amp;id=<?php echo $linha[id_pedido]; ?>"><img src="imagens/excluir.gif" width="16" height="16" border="0" /></a></td>
        <td width="6%" class="meio"><a href="principal.php?link=14&amp;id_pedido=<?php echo $id_pedido?>&amp;id_cliente=<?php echo $id_cliente ?>">detalhe</a></td>
      </tr>
	  <?php } ?>
    </table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
