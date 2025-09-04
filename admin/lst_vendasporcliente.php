<?php 
	include "funcoes.php";
	
	$pesquisa = $_POST["pesquisa"];
	if ($pesquisa == "S")
	{ 
		
		$txt_cliente 	= $_POST["txt_cliente"];
	}
	else
	{
		$txt_cliente 	= $_GET["txt_cliente"];
		$codigocliente 	= $_GET["id_cliente"];
	}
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
	color: #FFFFFF;
	font-size: 16px;
}
-->
</style>
</head>

<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><div align="center">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td class="tarja2"><form id="form1" name="form1" method="post" action="principal.php?link=19">
            <table width="100%" border="0" cellspacing="2" cellpadding="0">
              <tr>
                <td width="39%">&nbsp;<strong>Digite um valor para pesquisa</strong> </td>
                <td width="31%"><input name="txt_cliente" type="text" id="txt_cliente" value="<?php echo $txt_cliente ?>" /></td>
                <td width="4%"><input name="pesquisa" type="hidden" id="pesquisa" value="S" /></td>
                <td width="26%"><input type="submit" name="Submit" value="OK" /></td>
              </tr>
            </table>
                    </form>
          </td>
        </tr>
      </table>
      <strong>	  </strong>
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td><table width="100%" border="0" cellspacing="2" cellpadding="0">
            <tr>
              <td class="paginacao">Nome</td>
              <td class="paginacao">Email</td>
              <td class="paginacao">Telefone</td>
            </tr>
			<?php 
				$sql = "SELECT * FROM cliente WHERE cliente LIKE '$txt_cliente%' ORDER BY cliente";
				//echo $sql;
				$qry = mysql_query($sql);
				while ($linha = mysql_fetch_array($qry))
				{
				$id_cliente = $linha[id_cliente];				
				?>
            <tr>
              <td height="21" class="meio"><a href="principal.php?link=19&amp;id_cliente=<?php echo $id_cliente; ?>&amp;txt_cliente=<?php echo $txt_cliente ?>"><?php echo $linha[cliente] ?></a> </td>
              <td class="meio"><?php echo $linha[email] ?></td>
              <td class="meio"><?php echo $linha[fone] ?></td>
            </tr>
			<?php } ?>
          </table></td>
        </tr>
		
      </table>
	  
      <strong><br />
      <br />
      </strong>
      <table width="100%" height="21" border="0" cellpadding="0" cellspacing="0">
        <tr>
          <td align="center" background="imagens/img_cat.gif"><strong>
            <?php 
			if ($codigocliente !="")
			{
	
	?>
&nbsp;&nbsp;&nbsp;<span class="style1">Lista de Vendas </span></strong></td>
        </tr>
      </table>
      <strong>      </strong></div></td>
  </tr>
  <tr>
    <td><table width="100%" border="0" cellspacing="2" cellpadding="0">
      <tr>
        <td width="17%" class="paginacao"><strong>N&ordm; Pedido </strong></td>
        <td width="18%" class="paginacao"><strong>Data</strong></td>
        <td width="31%" class="paginacao"><strong>Cliente</strong></td>
        <td width="10%" class="paginacao"><strong>Status</strong></td>
        <td width="10%" class="paginacao"><strong>Total</strong></td>
        <td colspan="3" class="paginacao"><div align="center"><strong>A&ccedil;&atilde;o</strong></div></td>
        </tr>
		
		<?php

			
			$sql = "SELECT p.*, c.*, s.* FROM pedido p, cliente c, status s WHERE p.id_cliente = c.id_cliente and p.id_status = s.id_status and p.id_cliente = '$codigocliente'  ORDER BY p.data_pedido";
			//echo $sql;
			$qry = mysql_query($sql);
			while ($linha = mysql_fetch_array($qry)){
			$id_pedido = $linha[id_pedido];
			$id_cliente = $linha[id_cliente]	
		?>
      <tr>
        <td align="center" class="meio"><?php echo $linha[id_pedido]; ?></td>
        <td class="meio"><?php echo $linha[data_pedido] ?></td>
        <td class="meio"><?php echo $linha[cliente]; ?></td>
        <td class="meio"><?php echo $linha[status]; ?></td>
        <td align="center" class="meio"><?php echo $linha[total_pedido]; ?></td>
        <td width="4%" class="meio"><a href="principal.php?link=15&amp;acao=Alterar&amp;id=<?php echo $linha[id_pedido]; ?>"><img src="imagens/alterar.gif" width="16" height="16" border="0" /></a></td>
        <td width="4%" class="meio"><a href="principal.php?link=15&amp;acao=Excluir&amp;id=<?php echo $linha[id_pedido]; ?>"><img src="imagens/excluir.gif" width="16" height="16" border="0" /></a></td>
        <td width="6%" class="meio"><a href="principal.php?link=14&amp;id_pedido=<?php echo $id_pedido?>&amp;id_cliente=<?php echo $id_cliente ?>">detalhe</a></td>
      </tr>
	  <?php } ?>
    </table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <?php } ?>
</table>
</body>
</html>
