<?php
include "conexao.php";

$acao 			= $_GET["acao"];
$id				= $_GET["id"];
$id_pergunta 	= $_GET["id_pergunta"];

if ($acao != "")
{
	$sql 	= "SELECT p.*, r.* FROM pergunta p, resposta r WHERE p.id_pergunta = r.id_pergunta and id_resposta = '$id' ";
	
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
	$resposta		= $linha[resposta];
	$id_pergunta 	= $linha[id_pergunta];
	$totalvotos		= $linha[totalvotos];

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
	font-size: 16px;
	font-weight: bold;
}
-->
</style>
</head>

<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><div align="center"></div></td>
  </tr>
  <tr>
    <td><form id="form1" name="form1" method="post" action="op_resposta.php">
      <table width="20%" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td class="meio"><table width="314" border="0" align="center" cellpadding="3" cellspacing="0">
            <tr>
              <td colspan="2" align="center" bgcolor="#CCCCCC"><span class="style1">Cadastro de Respostas</span></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5">Pergunta</td>
              <td bgcolor="#F5F5F5"><select name= "id_pergunta">
                  <option></option>
                  <?php
				$sql = "SELECT * FROM pergunta ORDER BY pergunta";				
				$qry = mysql_query($sql);
				while ($linha = mysql_fetch_array($qry)){
				
				$valor = $linha[id_pergunta];
				
				if ($id_pergunta == $valor)
				{
					$selecionado = "selected";
				}
				else
				{
					$selecionado ="";
				}
				
				print "<option value = \"$valor\" $selecionado > $linha[pergunta] </option>";
								
				}
			
			?>
              </select></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5">Resposta</td>
              <td bgcolor="#F5F5F5"><input name="txt_resposta" type="text" id="txt_resposta" value="<?php echo $resposta; ?>" size="35" /></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5">Votos</td>
              <td bgcolor="#F5F5F5"><?php echo $totalvotos; ?>
                  <input name="txt_totalvotos" type="hidden" id="txt_totalvotos" value="<?php echo $totalvotos; ?>" /></td>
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
