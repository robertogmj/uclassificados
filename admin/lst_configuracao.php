<?php include "conexao.php";

$acao 	= $_GET["acao"];
$id 	= $_GET["id"];


	$sql = "SELECT * FROM configuracao ";	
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
</head>

<body>
<table width="458" border="1" align="center">
  <tr>
    <td><p align="center"><strong>Configura&ccedil;&otilde;es gerais </strong></p>
      <table width="100%" border="1">
      <tr>
        <td width="29%"><p><strong>Nome</strong></p>          </td>
        <td width="71%" colspan="3"><?php echo $nome; ?></td>
      </tr>
      <tr>
        <td height="33"><strong>Endere&ccedil;o</strong></td>
        <td colspan="3"><?php echo $endereco; ?></td>
      </tr>
      <tr>
        <td><strong>Bairro</strong></td>
        <td colspan="3"><?php echo $bairro; ?></td>
      </tr>
      <tr>
        <td><strong>Cidade</strong></td>
        <td colspan="3"><?php echo $cidade; ?></td>
      </tr>
      <tr>
        <td><strong>Cep</strong></td>
        <td colspan="3"><?php echo $cep; ?></td>
      </tr>
	        <tr>
        <td><strong>UF</strong></td>
        <td colspan="3"><?php echo $uf; ?></td>
      </tr>
      <tr>
        <td><strong>Fone</strong></td>
        <td colspan="3"><?php echo $fone; ?></td>
      </tr>
      <tr>
        <td><strong>CNPJ</strong></td>
        <td colspan="3"><?php echo $cnpj; ?></td>
      </tr>
      <tr>
        <td><strong>Titulo do Site </strong></td>
        <td colspan="3"><?php echo $titulo; ?></td>
      </tr>
      <tr>
        <td><strong>Email do Site </strong></td>
        <td colspan="3"><?php echo $email; ?></td>
      </tr>
      <tr>
        <td colspan="4"><div align="center"><strong><a href="principal.php?link=14">Alterar</a></strong></div></td>
        </tr>
    </table></td>
  </tr>
</table>
</body>
</html>
