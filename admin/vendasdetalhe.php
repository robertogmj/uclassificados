<?php
session_start();

$id_pedido 	= $_GET["id_pedido"];
$id_cliente = $_GET["id_cliente"]; 
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<style type="text/css">
<!--
.style1 {
	font-size: 16px;
	font-weight: bold;
}
.style2 {
	color: #990000;
	font-weight: bold;
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 11px;
}


		
		
-->
</style>
</head>

<body>
<?php 
	$sql  	= "SELECT * FROM cliente WHERE id_cliente = '$id_cliente'";
	$qry  	= mysql_query($sql);
	$linha 	= mysql_fetch_array($qry); 
?>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td bgcolor="#CCCCCC" class="meio"><table width="100%" border="0" cellspacing="1" cellpadding="5">
          <tr>
            <td width="56%" bgcolor="#FAFBCA"><strong>&nbsp;Nome: </strong><span class="style2"><?php echo $linha[cliente] ?></span></td>
            
            <td colspan="2" bgcolor="#FAFBCA"><strong>&nbsp;Cep:<span class="style2"> <?php echo $linha[cep] ?></span></strong></td>
            </tr>
        
          <tr>
            <td bgcolor="#FAFBCA">&nbsp;<strong>Endere&ccedil;o: <span class="style2"><?php echo $linha[endereco] ?></span></strong></td>
            <td colspan="2" bgcolor="#FAFBCA"><strong>&nbsp;Telefone: <span class="style2"><?php echo $linha[fone] ?></span></strong></td>
            </tr>
          <tr>
            <td bgcolor="#FAFBCA"><strong>&nbsp;Bairro: <span class="style2"><?php echo $linha[bairro] ?></span></strong></td>
            <td colspan="2" bgcolor="#FAFBCA"">&nbsp;<strong>UF: <span class="style2"><?php echo $linha[uf] ?></span></strong></td>
            </tr>
          <tr>
            <td bgcolor="#FAFBCA">&nbsp;<strong>Cidade: <span class="style2"><?php echo $linha[cidade] ?></span></strong></td>
            <td colspan="2" bgcolor="#FAFBCA">&nbsp;</td>
            </tr>
          
        </table></td>
      </tr>
      <tr>
        <td><p>&nbsp;</p>
          <p>&nbsp;</p>
          <table width="100%" border="0" cellspacing="2" cellpadding="0">
            <tr>
              <td colspan="4" bgcolor="#CCCCCC"><div align="center">
                <span class="style1">Produtos do seu carrinho </span></div></td>
              </tr>
            <tr>
              <td class="cat_cat"><strong>Produto</strong></td>
              <td class="cat_cat"><strong>Qtde</strong></td>
              <td class="cat_cat"><strong>Valor</strong></td>
              <td class="cat_cat"><strong>Subtotal</strong></td>
            </tr>
			<?php 
				$sql = mysql_query("SELECT p.*, c.* FROM produto p, carrinho c WHERE p.id_produto = c.id_produto and c.id_pedido = '$id_pedido'");
				
				$total = 0;
				$i= 0;
				
				while ($linha = mysql_fetch_array($sql))
				{
				
				$i++;
				$subtotal = $linha[preco] * $linha[qtde];
				$total = $total + $subtotal;
							
			
			?>
            <tr>
              <td class="meio"><strong><?php echo $linha[produto] ?></strong></td>
              <td class="meio"><strong><?php echo $linha[qtde] ?></strong></td>
              <td class="meio"><strong><?php echo $linha[valor] ?></strong></td>
              <td class="meio"><strong><?php echo $subtotal ?></strong></td>
            </tr>
			<?php } ?>
            <tr>
              <td height="19" colspan="2" class="meio">&nbsp;</td>
              <td class="meio"><strong>total</strong></td>
              <td class="meio"><strong><?php echo $total ?></strong></td>
            </tr>
          </table></td>
      </tr>
    </table></td>
  </tr>
</table>
<p>&nbsp;</p>
</body>
</html>
