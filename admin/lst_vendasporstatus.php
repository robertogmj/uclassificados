<?php 
	include "funcoes.php";
	$txt_idstatus 	= $_POST["txt_idstatus"];
	$data1 			= $_POST["txt_datainicial"];
	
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
          <td class="tarja2"><form id="form1" name="form1" method="post" action="">
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="23%"><strong>&nbsp;&nbsp;Digite a data</strong> </td>
                <td width="19%"><input name="txt_datainicial" type="text" id="txt_datainicial" value="<?php if ($data1 != "") {echo $data1; } ?>" /></td>
                <td width="40%">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  <select name="txt_idstatus" id="txt_idstatus">
                    <option value=""> selecione um status </option>
                    <?php
					$sql= "SELECT * FROM status";
					$qry = mysql_query($sql);
					while ($linha = mysql_fetch_array($qry))
					{?>
                    <option value="<?php echo $linha[id_status]?>" <?php if ( $linha[id_status] == $txt_idstatus) echo "selected" ?>> <?php echo $linha[status] ?> </option>
                    <?php } ?>
                  </select></td><td width="3%">&nbsp;</td>
                <td width="15%"><input type="submit" name="Submit" value="OK" /></td>
              </tr>
            </table>
                    </form>
          </td>
        </tr>
      </table>
      <strong>   	  
	  <br />
      </strong>
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td align="center" background="imagens/img_cat.gif"><strong class="style1">Lista de Vendas </strong></td>
        </tr>
      </table>
      <strong>      </strong></div></td>
  </tr>
  <tr>
    <td><table width="100%" border="0" cellspacing="2" cellpadding="0">
      <tr>
        <td width="15%" class="paginacao"><strong>N&ordm; Pedido </strong></td>
        <td width="19%" class="paginacao"><strong>Data</strong></td>
        <td width="32%" class="paginacao">Cliente</td>
        <td width="10%" class="paginacao">Status</td>
        <td width="10%" class="paginacao">Total</td>
        <td colspan="3" class="paginacao"><div align="center"><strong>A&ccedil;&atilde;o</strong></div></td>
        </tr>
		
		<?php 
			if ($data1 !="")
			{
				$data1 = databr($data1,1);
				
				$complemento = " AND p.data_pedido = '$data1'";
			}
			
			
			
			$sql = "SELECT p.*, c.*, s.* FROM pedido p, cliente c, status s WHERE p.id_cliente = c.id_cliente and p.id_status = s.id_status and s.id_status = '$txt_idstatus' $complemento ORDER BY p.data_pedido";
			//echo $sql;
			$qry = mysql_query($sql);
			while ($linha = mysql_fetch_array($qry)){
			$id_pedido = $linha[id_pedido];
			$id_cliente = $linha[id_cliente]	
		?>
      <tr>
        <td class="meio"><?php echo $linha[id_pedido]; ?></td>
        <td class="meio"><?php echo $linha[data_pedido] ?></td>
        <td class="meio"><?php echo $linha[cliente]; ?></td>
        <td class="meio"><?php echo $linha[status]; ?></td>
        <td class="meio"><?php echo $linha[total_pedido]; ?></td>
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
</table>
</body>
</html>
