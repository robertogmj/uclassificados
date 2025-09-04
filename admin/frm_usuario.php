<?php include "conexao.php";

$acao 	= $_GET["acao"];
$id 	= $_GET["id"];

if ($acao != "") 
{
	$sql = "SELECT * FROM administracao WHERE id_adm= $id";
	$resultado = mysql_query ($sql);
	
	$linha = mysql_fetch_array($resultado);
		
	$nome = $linha[nome];
	$email = $linha[email];
	$login = $linha[login];
	$senha = $linha[senha];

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
	font-size: 24px;
}
-->
</style>
</head>

<body>
<table width="99%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><div align="center" class="style1">Categorias</div></td>
  </tr>
  <tr>
    <td><form id="form1" name="form1" method="post" action="op_usuario.php">
      <table width="314" border="1" align="center" cellpadding="2" cellspacing="0">
        <tr>
          <td width="54"><strong>Nome</strong></td>
          <td width="292"><label>
            <input name="txt_nome" type="text" id="txt_nome" size="35" value= "<?php echo $nome; ?>" />
          </label></td>
        </tr>
        <tr>
          <td width="54">Email</td>
          <td><input name="txt_email" type="text" id="txt_email" size="35" value= "<?php echo $email; ?>" /></td>
        </tr>
        <tr>
          <td width="54">Login</td>
          <td><input name="txt_login" type="text" id="txt_login" size="35" value= "<?php echo $login; ?>" /></td>
        </tr>
        <tr>
          <td width="54">Senha</td>
          <td><input name="txt_senha" type="password" id="txt_senha" size="35" value= "<?php echo $senha; ?>" /></td>
        </tr>
        <tr>
          <td colspan="2"><label>
              <div align="center">
                <input type="hidden" name="id" value= " <?php echo $id; ?>" />
                <input type="hidden" name="acao" value = "<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
                <input type="submit" name="Submit" value="<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
              </div>
            </label></td>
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
