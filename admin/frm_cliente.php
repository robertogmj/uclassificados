<?php

session_start();

include "conexao.php";

$acao 	= $_GET["acao"];
$id		= $_GET["id"];
$id_categoria = $_GET[id_categoria];

if ($acao != "")
{
	$sql 	= "SELECT * FROM cliente WHERE id_cliente = '$id'  ";
	
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
	$id_cliente 	 = $linha[id_cliente];
	$nome			 = $linha[nome];
	$login			 = $linha[login];
	$logo			 = $linha[logo];
	$cpf			 = $linha[cpf];
	$endereco		 = $linha[endereco];
	$bairro			 = $linha[bairro];
	$cidade			 = $linha[cidade];
	$uf				 = $linha[uf];
	$cep			 = $linha[CEP];
	$email			 = $linha[email];
	$sexo			 = $linha[sexo];
	$fone			 = $linha[fone];
	$clitipo		 = $linha[clipct];
	$clipct			 = $linha[clitipo];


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
    <td><form action="op_cliente.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
      <table width="54%" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td class="meio"><table width="403" border="0" align="center" cellpadding="2" cellspacing="0">
            <tr>
              <td colspan="2" align="center" bgcolor="#CCCCCC"><span class="style2">Cadastro de Clientes </span></td>
            </tr>
            <tr>
              <td width="83" bgcolor="#F5F5F5"><strong>Tipo de Cliente:</strong></td>
              <td width="314" bgcolor="#F5F5F5"><select name= "txttipo" id="txttipo" >
                  <option value="registrado">Visitante</option>
                  <option value="anunciante">Anunciante</option>
                  <option value="administrador">Administrador</option>
              </select></td>
            </tr>
            <tr>
              <td width="83" bgcolor="#F5F5F5"><strong>Pacote:</strong></td>
              <td width="314" bgcolor="#F5F5F5"><select name= "txtpacote" id="txtpacote" >
                  <?php
				$sql = "SELECT * FROM pacote ORDER BY limite";				
				$qry = mysql_query($sql);
				while ($linha = mysql_fetch_array($qry))
				{?>
                  <option value ="<?php echo $linha[pacote]; ?>"<?php if ($linha[pacote] == $clipct) echo "selected"; ?>><?php echo $linha[pacote]; ?> </option>
                  <?php } ?>
              </select></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>Nome: </strong></td>
              <td bgcolor="#F5F5F5"><label>
                <input name="txt_cliente" type="text" id="txt_cliente" value="<?php echo $nome; ?>" size="50" />
              </label></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>login: </strong></td>
              <td bgcolor="#F5F5F5"><label>
                <input name="txt_login" type="text" id="txt_login" value="<?php echo $login; ?>" size="50" />
              </label></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>Email: </strong></td>
              <td bgcolor="#F5F5F5"><label>
                <input name="txt_email" type="text" id="txt_email" value="<?php echo $email; ?>" size="50" />
              </label></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>CPF: </strong></td>
              <td bgcolor="#F5F5F5"><label>
                <input name="txt_cpf" type="text" id="txt_cpf" value="<?php echo $cpf; ?>" size="50" />
              </label></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>Endereço: </strong></td>
              <td bgcolor="#F5F5F5"><label>
                <input name="txt_endereco" type="text" id="txt_endereco" value="<?php echo $endereco; ?>" size="50" />
              </label></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>Bairro: </strong></td>
              <td bgcolor="#F5F5F5"><label>
                <input name="txt_bairro" type="text" id="txt_bairro" value="<?php echo $bairro; ?>" size="50" />
              </label></td>
            </tr>  
            <tr>
              <td bgcolor="#F5F5F5"><strong>Cidade: </strong></td>
              <td bgcolor="#F5F5F5"><label>
                <input name="txt_cidade" type="text" id="txt_cidade" value="<?php echo $cidade; ?>" size="50" />
              </label></td>
            </tr>  
            <tr>
              <td bgcolor="#F5F5F5"><strong>UF: </strong></td>
              <td bgcolor="#F5F5F5"><label>
                <input name="txt_uf" type="text" id="txt_uf" value="<?php echo $uf; ?>" size="50" />
              </label></td>
            </tr>
			<tr>
              <td bgcolor="#F5F5F5"><strong>CEP: </strong></td>
              <td bgcolor="#F5F5F5"><label>
                <input name="txt_cep" type="text" id="txt_cep" value="<?php echo $cep; ?>" size="50" />
              </label></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>Telefone: </strong></td>
              <td bgcolor="#F5F5F5"><label>
                <input name="txt_fone" type="text" id="txt_fone" value="<?php echo $fone; ?>" size="50" />
              </label></td>
            </tr>                
            <tr>
              <td bgcolor="#F5F5F5"><strong>Sexo: </strong></td>
              <td bgcolor="#F5F5F5"><label>
             							<select name="txt_sexo">
	                                    <option value="M" <? if ($sexo=="M"){echo "selected";} ?> >Masculino</option>
	                                    <option value="F" <? if ($sexo=="F"){echo "selected";} ?> > Feminino</option>
	                                    </select>

                                  </td>
              </label></td>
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
