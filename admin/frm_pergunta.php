<?php
include "conexao.php";

$acao 	= $_GET["acao"];
$id		= $_GET["id"];

if ($acao != "")
{
	$sql 	= "SELECT * FROM pergunta WHERE id_pergunta = '$id' ";
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
	$pergunta = $linha[pergunta];
	$total = $linha[totalgeral];

} 

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<style type="text/css">
<!--
.style1 {font-size: 18px}
.style2 {font-size: 16px}
-->
</style>
</head>

<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="25%"><div align="center"></div></td>
    <td width="50%" align="center">&nbsp;</td>
    <td width="25%">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="3"><form id="form1" name="form1" method="post" action="op_pergunta.php">
      <table width="37%" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td class="meio"><table width="314" border="0" align="center" cellpadding="3" cellspacing="0">
            <tr>
              <td colspan="2" align="center" bgcolor="#CCCCCC"><span class="style1"> <span class="style2">
                <label><strong>Inserir Pergunta </strong></label>
              </span></span></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5">Pergunta</td>
              <td bgcolor="#F5F5F5"><input name="txt_pergunta" type="text" id="txt_pergunta" value="<?php echo $pergunta; ?>" size="35" /></td>
            </tr>
            <?php if ($acao != "") {
		
		?>
            <tr>
              <td bgcolor="#F5F5F5">Ativo</td>
              <td bgcolor="#F5F5F5"><select name="txt_ativo" id="txt_ativo">
                  <option value="N">N&atilde;o</option>
                  <option value="S">Sim</option>
                </select>
              </td>
            </tr>
            <?php } ?>
            <tr>
              <td bgcolor="#F5F5F5">Total</td>
              <td bgcolor="#F5F5F5"><?php echo $total; ?></td>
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
    </form>    </td>
  </tr>
  <tr>
    <td colspan="3">&nbsp;</td>
  </tr>
</table>
</body>
</html>
