<?php include "conexao.php";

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
		
	
	<form id="form1" name="form1" method="post" action="../--op_cliente.php">
      <table width="314" border="1" align="center" cellpadding="2" cellspacing="0">
        <tr>
          <td width="76">Email</td>
          <td><input name="txt_email" type="text" id="txt_email" size="35" value= "<?php echo $_SESSION[cliente][EMAIL]; ?>" /></td>
        </tr>
        <tr>
          <td width="76">senha</td>
          <td><input name="txt_senha" type="password" id="txt_senha" size="35" value= "<?php echo $_SESSION[cliente][SENHA]; ?>" /></td>
        </tr>
        <tr>
          <td width="76">confirma</td>
          <td><input name="txt_confirma" type="password" id="txt_confirma" size="35" value= "<?php echo $senha; ?>" /></td>
		  </tr>
          <td width="76"><strong>Nome</strong></td>
          <td width="292"><label>
            <input name="txt_nome" type="text" id="txt_nome" size="35" value= "<?php echo $_SESSION[cliente][NOME]; ?>" />
          </label></td>
        </tr>
		<tr>
          <td width="76"><strong>Endere&ccedil;o</strong></td>
          <td width="292"><label>
            <input name="txt_endereco" type="text" id="txt_endereco" size="35" value= "<?php echo $_SESSION[cliente][ENDERECO]; ?>" />
          </label></td>
        </tr>
		<tr>
          <td width="76"><strong>Bairro</strong></td>
          <td width="292"><label>
            <input name="txt_bairro" type="text" id="txt_bairro" size="35" value= "<?php echo $_SESSION[cliente][BAIRRO]; ?>" />
          </label></td>
        </tr>
		<tr>
          <td width="76"><strong>Cidade</strong></td>
          <td width="292"><label>
            <input name="txt_cidade" type="text" id="txt_cidade" size="35" value= "<?php echo $_SESSION[cliente][BAIRRO];; ?>" />
          </label></td>
        </tr>
		<tr>
          <td width="76"><strong>Cep</strong></td>
          <td width="292"><label>
            <input name="txt_cep" type="text" id="txt_cep" size="35" value= "<?php echo $_SESSION[cliente][CEP]; ?>" />
          </label></td>
        </tr>
		<tr>
          <td width="76"><strong>UF</strong></td>
          <td width="292"><label>
            <input name="txt_uf" type="text" id="txt_uf" size="35" value= "<?php echo $_SESSION[cliente][UF]; ?>" />
          </label></td>
        </tr>
		<tr>
          <td width="76"><strong>Fone</strong></td>
          <td width="292"><label>
            <input name="txt_fone" type="text" id="txt_fone" size="35" value= "<?php echo $_SESSION[cliente][FONE]; ?>" />
          </label></td>
        </tr>
        <tr>
          <td colspan="2"><label>
              <div align="center">
                <input type="submit" name="Submit" value="Salvar" />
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
