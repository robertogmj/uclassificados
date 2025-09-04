<?php

session_start();

include "conexao.php";

$acao 	= $_GET["acao"];
$id		= $_GET["id"];
$id_categoria = $_GET[id_categoria];

if ($acao != "")
{
	$sql 	= "SELECT * FROM pacote WHERE id_pct = '$id'  ";
	
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
	$id_pct			 = $linha[id_pct];
	$pacote			 = $linha[pacote];
	$limite			 = $linha[limite];

} 

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<script type="text/javascript" src="jscripts/tiny_mce/tiny_mce.js"></script>
<script type="text/javascript">
<!--
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
//-->
</script>


<style type="text/css">
<!--
.style2 {font-size: 20px}
-->
</style>
</head>

<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><div align="center"></div></td>
  </tr>
  <tr>
    <td><form action="op_pacote.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
      <table width="54%" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td class="meio"><table width="403" border="0" align="center" cellpadding="2" cellspacing="0">
            <tr>
              <td colspan="2" align="center" bgcolor="#CCCCCC"><span class="style2">Cadastro de Produto </span></td>
            </tr>            
            <tr>
              <td bgcolor="#F5F5F5"><strong>Pacote: </strong></td>
              <td bgcolor="#F5F5F5"><label>
                <input name="txt_pacote" type="text" id="txt_pacote" value="<?php echo $pacote; ?>" size="50" />
              </label></td>
            </tr> 
            <tr>
              <td bgcolor="#F5F5F5"><strong>Limite: </strong></td>
              <td bgcolor="#F5F5F5"><label>
                <input name="txt_limite" type="text" id="txt_limite" value="<?php echo $limite; ?>" size="50" />
              </label></td>
            </tr>            
            <tr>
              <td bgcolor="#F5F5F5">&nbsp;</td>
              <td bgcolor="#F5F5F5">&nbsp;</td>
            </tr>
            <tr>
              <td colspan="2" bgcolor="#F5F5F5"><div align="center">
                  <input type="submit" name="Submit" value="<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
                  <input name="acao" type="hidden" id="acao" value="<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
                  <input name="id" type="hidden" id="id" value="<?php echo $id; ?>" />
                  
              </div></td>
            </tr>
          </table></td>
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
