<?php 
	session_start();
	$sql = mysql_query ("SELECT * FROM configuracao");
	$linha = mysql_fetch_array($sql); 
	
	$nome 		= $linha[Nome_empresa];
	$endereco 	= $linha[endereco];
	$bairro 	= $linha[Bairro];
	$cidade 	= $linha[cidade];
	$cep 		= $linha[CEP];
	$uf 		= $linha[UF];
	$fone 		= $linha[Fone];
	$cnpj 		= $linha[CNPJ];
	$titulo 	= $linha[Titulo_site];
	$email 		= $linha[email_site];


$data = date("Ymd");

  if ($_SESSION[cliente][NOME]== null){
  	echo "<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=11&pagina=13'>";
  }
  else{
  
  $num_compra = @mysql_result(mysql_query("SELECT num_compra FROM compras ORDER BY num_compra DESC"),0,num_compra)+1;
  $chave_cesta = @array_keys($_SESSION[cesta]);
  
  for($i=0;$i<sizeof($chave_cesta); $i++){
  	$indice = $chave_cesta[$i];
	
	 //inserir no banco de dados
	 
	mysql_query("INSERT INTO compras(num_compra,id_cliente , data, id_produto , qtde , valor,pago) VALUES 
	('$num_compra','".$_SESSION[cliente][ID]."', '$data','".$_SESSION[cesta][$indice][ID_PRODUTO]."', '".$_SESSION[cesta][$indice][QTDE]."','".$_SESSION[cesta][$indice][PRECO]."','N')");
  
  
  }
  
  }

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<style type="text/css">
<!--
.style4 {font-size: 18px}
-->
</style>
<link href="estilos.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
.style6 {
	color: #003366;
	font-weight: bold;
}
.style7 {color: #FF0000}
-->
</style>
</head>

<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td colspan="5"><img src="imagens/dados_compra.jpg" height="38" /> <img src="imagens/barra.gif" width="100%" height="5" /></td>
      </tr>
      <tr>
        <td colspan="5"></td>
      </tr>
      <tr>
        <td colspan="4" class="lado2">Compra de:
          <?php  echo $_SESSION[cliente][NOME]; ?></td>
        <td class="lado2">Data:
          <?php  echo inteiro_data($data); ?></td>
      </tr>
      <tr>
        <td colspan="5" class="fundo"><table width="100%" border="0" cellspacing="2" cellpadding="2">
            <tr>
              <td colspan="5"><span class="style6">DADOS PARA ENTREGA </span></td>
            </tr>
            <tr>
              <td width="9%">Endere&ccedil;o: </td>
              <td width="51%" class="lado2"><?php  echo $_SESSION[cliente][ENDERECO]; ?></td>
              <td width="2%">&nbsp;</td>
              <td width="8%">Cep: </td>
              <td width="30%" class="lado2"><?php  echo $_SESSION[cliente][CEP]; ?></td>
            </tr>
            <tr>
              <td>Bairro: </td>
              <td class="lado2"><?php  echo $_SESSION[cliente][BAIRRO]; ?></td>
              <td>&nbsp;</td>
              <td>Telefone: </td>
              <td class="lado2"><?php  echo $_SESSION[cliente][FONE]; ?></td>
            </tr>
            <tr>
              <td>Cidade: </td>
              <td class="lado2"><?php  echo $_SESSION[cliente][CIDADE]; ?></td>
              <td>&nbsp;</td>
              <td>UF: </td>
              <td class="lado2"><?php  echo $_SESSION[cliente][UF]; ?></td>
            </tr>
        </table></td>
      </tr>
      <tr>
        <td colspan="5">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="5"></td>
      </tr>
      <tr>
        <td colspan="5" class="lado2"><span class="style6">DADOS DA ENTREGA </span></td>
      </tr>
      <tr>
        <td colspan="5" class="lado1"><table width="100%" border="0" cellpadding="0" cellspacing="0" bordercolor="#000000">
            <tr>
              <td width="62%" bordercolor="#000000" class="linha">Produto</td>
              <td width="9%" class="linha">Qtde</td>
              <td width="12%" class="linha">Valor</td>
              <td width="17%" class="linha">Subtotal</td>
            </tr>
            <?php  
		  
		  
		  $chave_cesta = @array_keys($_SESSION[cesta]);
		  for($i=0; $i<sizeof($chave_cesta); $i++){
		  	$indice = $chave_cesta[$i];
			$subtotal= $_SESSION[cesta][$indice][QTDE] * $_SESSION[cesta][$indice][PRECO];
			$total += $subtotal;
		  
		  ?>
            <tr>
              <td class="linha"><?php  echo $_SESSION[cesta][$indice][ID_PRODUTO] ." - ".$_SESSION[cesta][$indice][PRODUTO]; ?></td>
              <td class="linha"><?php  echo $_SESSION[cesta][$indice][QTDE]; ?></td>
              <td class="linha">R$
                <?php  echo number_format($_SESSION[cesta][$indice][PRECO],2,',','.'); ?></td>
              <td class="linha">R$
                <?php  echo number_format($subtotal,2,',','.'); ?></td>
            </tr>
            <?php  } ?>
        </table></td>
      </tr>
      <tr>
        <td colspan="3">&nbsp;</td>
        <td width="30%"><div align="right">Total a pagar </div></td>
        <td width="18%">R$
          <?php  echo number_format($total,2,',','.'); ?></td>
      </tr>
      <tr>
        <td colspan="3">&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td colspan="5"><img src="imagens/formapagamento.jpg" /> <img src="imagens/barra.gif" width="100%" height="5" /></td>
      </tr>
      <tr>
        <td><img src="imagens/depositos.jpg" width="200" height="150" /></td>
        <td width="24%"><img src="imagens/bb.jpg" width="50" height="50" /></td>
        <td><img src="imagens/banco_itau.jpg" width="55" height="52" /></td>
        <td align="center"><img src="imagens/bradesco.jpg" width="67" height="55" /></td>
        <td><img src="imagens/bb.jpg" width="50" height="50" /></td>
      </tr>
      <tr>
        <td colspan="5"><img src="imagens/barra.gif" width="100%" height="5" /></td>
      </tr>
      <tr>
        <td width="29%">Total:  R$ <span class="style7">
          <?php  echo number_format($total-$total*0.1 ,2,',','.'); ?>
          - </span></td>
        <td colspan="4">Desconto de <span class="style7">R$
          <?php  echo number_format($total*0.1 ,2,',','.'); ?>
        </span></td>
      </tr>
      <tr>
        <td colspan="5"><img src="imagens/barra.gif" width="100%" height="5" /></td>
      </tr>
      <tr>      </tr>
      <tr>
        <td colspan="5"><div align="center">
          <table width="96%" border="0" cellspacing="2" cellpadding="0">
            <tr>
              <td width="24%" class="texto"><p><strong>BANCO DO BRASIL </strong></p>
                  <p><strong>Ag&ecirc;ncia</strong>: 1613-6 <br />
                      <strong>Conta</strong>: 13644-1 <br />
                  Manoel Jailton Sousa do   Nascimento</p></td>
              <td width="22%" class="texto"><p><strong>BANCO DO BRASIL </strong></p>
                  <p><strong>Ag&ecirc;ncia</strong>:1613-6<br />
                      <strong>Conta</strong>: 35863-0 <br />
                  Intelimax comercio Ltda </p></td>
              <td width="25%" class="texto"><p><strong>BANCO ITA&Uacute; </strong></p>
                  <p><strong>Ag&ecirc;ncia</strong>: 0365 <br />
                      <strong>Conta</strong>: 77201-1 <br />
                  Manoel Jailton Sousa do   Nascimento</p></td>
              <td width="29%" class="texto"><p><strong>BANCO BRADESCO </strong></p>
                  <p><strong>Ag&ecirc;ncia</strong>: 1180-0 <br />
                      <strong>Conta</strong>: 12068-5 <br />
                  Manoel Jailton Sousa do   Nascimento</p></td>
            </tr>
            <tr>
              <td colspan="4" class="c_linha">&nbsp;</td>
            </tr>
          </table>
        </div></td>
      </tr>
      <tr>
        <td colspan="5" align="center"></div></td>
      </tr>
      <tr>
        <td colspan="5" align="center"><a href="index.php?link=15"><img src="imagens/finaliza.gif" width="156" height="26" border="0" /></a>&nbsp;</td>
      </tr>
      <tr>
        <td colspan="5">&nbsp;</td>
      </tr>
    </table>
    <p>&nbsp;</p></td>
  </tr>
</table>
</body>
</html>

<?php  
 function inteiro_data($data){
 	if ($data != ""){
	$data = substr($data,6,2)."/".substr($data,4,2)."/".substr($data,0,4);
	return $data;
	}
 }
?>
