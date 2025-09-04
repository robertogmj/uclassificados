<?php
include "conexao.php";

$acao 	= $_GET["acao"];
$id		= $_GET["id"];

if ($acao != "")
{
	$sql 	= "SELECT p.*, c.*, s.* FROM pedido p, cliente c, status s WHERE p.id_cliente = c.id_cliente and p.id_status = s.id_status and p.id_pedido = '$id' ";
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
	$txt_idstatus   = $linha[id_status];
	$txt_data		= $linha[data_pedido];
	$txt_cliente	= $linha[cliente];
	$txt_total		= $linha[total_pedido];
	

} 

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
    <td><div align="center">Cadastro de Categorias </div></td>
  </tr>
  <tr>
    <td><form id="form1" name="form1" method="post" action="op_pedido.php">
      <table width="314" border="1" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td>Status</td>
          <td><label>
            <select name="txt_idstatus" id="txt_idstatus">
			<option value=""> selecione um status </option>
			
			<?php
					$sql= "SELECT * FROM status";
					$qry = mysql_query($sql);
					while ($linha = mysql_fetch_array($qry))
					{?>
					
				<option value="<?php echo $linha[id_status]?>" <?php if ( $linha[id_status] == $txt_idstatus) echo "selected" ?>> <?php echo $linha[status] ?> </option>
				<?php } ?>
            </select>
          </label></td>
        </tr>
		
		
        <tr>
          <td>Cliente</td>
          <td><?php echo $txt_cliente ?> </td>
        </tr>
        <tr>
          <td>Data</td>
          <td><?php echo $txt_data ?></td>
        </tr>
        <tr>
          <td>Total</td>
          <td><?php echo $txt_total ?></td>
        </tr>
        <tr>
          <td colspan="2"><div align="center">
            <input type="submit" name="Submit" value="<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
            <input name="acao" type="hidden" id="acao" value="<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
            <input name="id" type="hidden" id="id" value="<?php echo $id; ?>" />
          </div></td>
          </tr>
      </table>
        </form>
    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
