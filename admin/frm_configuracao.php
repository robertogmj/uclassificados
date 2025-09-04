<?php include "conexao.php";


  $sql = "SELECT * FROM configuracao";
	$resultado = mysql_query ($sql);
	$linha = mysql_fetch_array($resultado);
	
	
	$nome = $linha[Nome_empresa];
	$endereco = $linha[endereco];
	$bairro = $linha[Bairro];
	$cidade = $linha[cidade];
	$cep = $linha[CEP];
	$uf = $linha[UF];
	$fone = $linha[Fone];
	$cnpj = $linha[CNPJ];
	$titulo = $linha[Titulo_site];
	$email = $linha[email_site];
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
    <td>
		
	
	<form id="form1" name="form1" method="post" action="op_configuracao.php">
      <table width="314" border="1" align="center" cellpadding="2" cellspacing="0">
        <tr>
          <td width="76"><strong>Nome</strong></td>
          <td width="224"><label>
            <input name="txt_nome" type="text" id="txt_nome" size="35" value= "<?php echo $nome; ?>" />
          </label></td>
        </tr>
		<tr>
          <td width="76"><strong>Endere&ccedil;o</strong></td>
          <td width="224"><label>
            <input name="txt_endereco" type="text" id="txt_endereco" size="35" value= "<?php echo $endereco; ?>" />
          </label></td>
        </tr>
		<tr>
          <td width="76"><strong>Bairro</strong></td>
          <td width="224"><label>
            <input name="txt_bairro" type="text" id="txt_bairro" size="35" value= "<?php echo $bairro; ?>" />
          </label></td>
        </tr>
		<tr>
          <td width="76"><strong>Cidade</strong></td>
          <td width="224"><label>
            <input name="txt_cidade" type="text" id="txt_cidade" size="35" value= "<?php echo $cidade; ?>" />
          </label></td>
        </tr>
		<tr>
          <td width="76"><strong>Cep</strong></td>
          <td width="224"><label>
            <input name="txt_cep" type="text" id="txt_cep" size="35" value= "<?php echo $cep; ?>" />
          </label></td>
        </tr>
		<tr>
          <td width="76"><strong>UF</strong></td>
          <td width="224"><label>
            <input name="txt_uf" type="text" id="txt_uf" size="35" value= "<?php echo $uf; ?>" />
          </label></td>
        </tr>
		<tr>
          <td width="76"><strong>Fone</strong></td>
          <td width="224"><label>
            <input name="txt_fone" type="text" id="txt_fone" size="35" value= "<?php echo $fone; ?>" />
          </label></td>
        </tr>
		<tr>
          <td width="76"><strong>CNPJ</strong></td>
          <td width="224"><label>
            <input name="txt_cnpj" type="text" id="txt_cnpj" size="35" value= "<?php echo $cnpj; ?>" />
          </label></td>
        </tr>
		<tr>
          <td width="76"><strong>Titulo_Site</strong></td>
          <td width="224"><label>
            <input name="txt_titulo" type="text" id="txt_titulo" size="35" value= "<?php echo $titulo; ?>" />
          </label></td>
        </tr>
		
		<tr>
          <td width="76"><strong>Email_site</strong></td>
          <td width="224"><label>
            <input name="txt_email" type="text" id="txt_email" size="35" value= "<?php echo $email; ?>" />
          </label></td>
        </tr>
        <tr>
          <td colspan="2"><label>
              <div align="center">
                <input type="submit" name="Submit" value="Alterar" />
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
