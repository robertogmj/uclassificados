<?php include "conexao.php";

$acao 	= $_GET["acao"];
$id 	= $_GET["id"];

if ($acao != "") 
{
	$sql = "SELECT * FROM status WHERE id_status= $id";
	$resultado = mysql_query ($sql);
	$linha = mysql_fetch_array($resultado);
	
	
	$status = $linha[status];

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
	font-size: 20px;
}
-->
</style>
</head>

<body>
<table width="99%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><div align="center" class="style1"></div></td>
  </tr>
  <tr>
    <td><form id="form1" name="form1" method="post" action="op_status.php">
      <table width="51%" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td class="meio"><table width="314" border="0" align="center" cellpadding="3" cellspacing="0">
            <tr>
              <td colspan="2" align="center" bgcolor="#CCCCCC"><label><span class="style1">Status</span></label></td>
            </tr>
            <tr>
              <td width="76" bgcolor="#F5F5F5"><strong>Categoria</strong></td>
              <td width="224" bgcolor="#F5F5F5"><input name="txt_status" type="text" id="txt_status" size="35" value= "<?php echo $status; ?>" /></td>
            </tr>
            <tr>
              <td colspan="2" bgcolor="#F5F5F5"><label>
                  <div align="center">
                    <input type="hidden" name="id" value= " <?php echo $id; ?>" />
                    <input type="hidden" name="acao" value = "<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
                    <input type="submit" name="Submit" value="<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
                  </div>
                </label></td>
            </tr>
            <tr>
              <td colspan="2" bgcolor="#F5F5F5">&nbsp;</td>
            </tr>
          </table></td>
        </tr>
      </table>
    </form></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
