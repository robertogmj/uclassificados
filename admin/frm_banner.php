<?php
include "conexao.php";

$acao 	= $_GET["acao"];
$id		= $_GET["id"];

if ($acao != "")
{
	$sql 	= "SELECT * FROM banner WHERE id_banner = '$id' ";
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
	$nomearquivo = $linha[nomearquivo];
	$descricao	 = $linha[descricao];
	$site	 	 = $linha[site];

} 

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<style type="text/css">
<!--
.style2 {font-size: 18px}
-->
</style>
</head>

<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><div align="center"></div></td>
  </tr>
  <tr>
    <td><form action="op_banner.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
      <table width="1%" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td class="meio"><table width="314" border="0" align="center" cellpadding="3" cellspacing="0">
            <tr>
              <td colspan="2" align="center" bgcolor="#CCCCCC"><label><span class="style2">Cadastro de Banner </span></label></td>
            </tr>
            <tr>
              <td width="105" bgcolor="#F5F5F5">Nome Arquivo </td>
              <td width="266" bgcolor="#F5F5F5"><input name="txt_nomearquivo" type="text" id="txt_nomearquivo" value="<?php echo $nomearquivo; ?>" size="35" /></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5">Upload</td>
              <td bgcolor="#F5F5F5"><input name="arquivo" type="file" id="arquivo" /></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5">Anunciante</td>
              <td bgcolor="#F5F5F5"><input name="txt_descricao" type="text" id="txt_descricao" value="<?php echo $descricao; ?>" /></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5">Site</td>
              <td bgcolor="#F5F5F5"><input name="txt_site" type="text" id="txt_site" value="<?php echo $site; ?>" /></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5">Ativo</td>
              <td bgcolor="#F5F5F5"><select name="txt_ativo" id="txt_ativo">
                  <option value="S">SIM</option>
                  <option value="N">N&atilde;o</option>
                </select>
              </td>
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
