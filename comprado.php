<?php 
include "conexao.php";
$NomeSite = "mjailton.com.br";
$URL = "www.mjailton.com.br";
$EmailSite = "mjailton@mjailton.com.br";

$data = date("Ymd");

  if ($_SESSION[cliente][NOME]== null){
  	echo "<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=11&pagina=13'>";
  }
  else{
  
  $id_compra = @mysql_result(mysql_query("SELECT id_compra FROM compras ORDER BY id_compra DESC"),0,id_compra)+1;
  $chave_cesta = @array_keys($_SESSION[cesta]);
  
  for($i=0;$i<sizeof($chave_cesta); $i++){
  	$indice = $chave_cesta[$i];
	
	 //inserir no banco de dados
	 
	 mysql_query("INSERT INTO compras VALUES ('$id_compra','".$_SESSION[cliente][ID]."', '$data','".$_SESSION[cesta][$indice][PRODUTO]."', '".$_SESSION[cesta][$indice][QTDE]."','".$_SESSION[cesta][$indice][PRECO]."')");
  


		}

$mensagem = "

<p align=center><font size=4><b><font face=Verdana>$NomeSite</font></b></font><font face=Verdana><br>

    <font size=1>Site: <a href=\"$URL\">$URL</a><br>

  E-mail: <a href=\"mailto:$EmailSite\">$EmailSite</a><br>

    </font></font></p>

  <center>

    <table width=100%  border=0 cellspacing=0 cellpadding=0>

    <tr>

      <td>

	  <font size=1 face=Verdana><img src=$URL/imagens/barra.gif width=100% height=5>

	  </font>

	  <table width=100%  border=0 cellspacing=0 cellpadding=0>

        <tr>

          <td width=50%><font size=1 face=Verdana><b>Compra de ".$_SESSION[cliente][NOME]."</b></font></td>

          <td align=right><font size=1 face=Verdana><b>Data:</b> ".inteirodata($data)."</font></td>

        </tr>

      </table>

	  </td>

    </tr>

    <tr>

      <td><font size=1 face=Verdana><img src=$URL/imagens/barra.gif width=100% height=5>

        </font>

        <table width=100%  border=0 cellspacing=0 cellpadding=0>

          <tr>

            <td colspan=2><font size=1 face=Verdana><b>DADOS DA ENTREGA DO PRODUTO </b></font></td>

            </tr>

          <tr>

            <td width=50%><font size=1 face=Verdana>Endereço: <b>".$_SESSION[cliente][ENDERECO]."</b></font></td>

            <td><font size=1 face=Verdana>CEP: <b>".$_SESSION[cliente][CEP]."</b></font></td>

          </tr>

          <tr>

            <td><font size=1 face=Verdana>Bairro: <b>".$_SESSION[cliente][BAIRRO]."</b></font></td>

            <td><font size=1 face=Verdana>Telefone: <b>".$_SESSION[cliente][TELEFONE]."</b></font></td>

          </tr>

          <tr>

            <td><font size=1 face=Verdana>Cidade: <b>".$_SESSION[cliente][CIDADE]."/".$_SESSION[cliente][ESTADO]."</b></font></td>

            <td>&nbsp</td>

          </tr>

        </table></td>

    </tr>

    <tr>

      <td><font size=1 face=Verdana><img src=$URL/imagens/barra.gif width=100% height=5>

	      <b>SUA COMPRA</b>

        </font>

        <table width=100%  border=1 cellpadding=2 cellspacing=0 bordercolor=#000000>

        <tr>

          <td width=55% height=20><font size=1 face=Verdana><b>Produto</b></font></td>

          <td width=8% height=20 align=center><font size=1 face=Verdana><b>Qtde</b></font></td>

          <td width=19% height=20 align=right><font size=1 face=Verdana><b>Valor</b></font></td>

          <td width=18% height=20 align=right><font size=1 face=Verdana><b>Subtotal</b></font></td>

        </tr>

";

		$chave_cesta  =  array_keys($_SESSION[cesta]);

		for($i=0; $i<sizeof($chave_cesta); $i++) { 

		$indice   =   $chave_cesta[$i];

		$subtotal =   $_SESSION[cesta][$indice][QTDE] * $_SESSION[cesta][$indice][PRECO];

		$total   +=   $subtotal;

$mensagem.="

        <tr>

		  <td width=51% height=25><font size=1 face=Verdana>".$_SESSION[cesta][$indice][PRODUTO]."</font></td>

          <td width=8% height=25 align=center><font size=1 face=Verdana>".$_SESSION[cesta][$indice][QTDE]."</font></td>

          <td width=19% height=25 align=right><font size=1 face=Verdana>R$ ".number_format($_SESSION[cesta][$indice][PRECO],2,',','.')."</font></td>

          <td width=18% height=25 align=right><font size=1 face=Verdana>R$ ".number_format($subtotal,2,',','.')."</font></td>

        </tr>";

		}

$mensagem.="

		</table>

        <table width=100%  border=0 cellspacing=0 cellpadding=0>

        <tr>

          <td colspan=2>&nbsp</td>

          <td align=right><font size=1 face=Verdana>Total da compra: </font></td>

          <td align=right><font size=1 face=Verdana>R$ ".number_format($total,2,',','.')."</font></td>

        </tr>



        <tr>

          <td colspan=2>&nbsp</td>

          <td width=19% align=right bgcolor=#FFF0F0><font size=1 face=Verdana><b>Total a pagar:</b></font></td>

          <td width=18% align=right bgcolor=#FFF0F0><font size=1 face=Verdana><b>R$ ".number_format($total,2,',','.')."</b></font></td>

        </tr>

		</table>

	  </td>

    </tr>

    <tr>

      <td>

        <font size=1 face=Verdana>";

	  if ($pagamento ==  deposito || $pagamento == transferencia) { 

$mensagem.="	  <img src=$URL/imagens/barra.gif width=100% height=5>

        </font>

        <table width=100%  border=0 cellspacing=0 cellpadding=0>

          <tr>

            <td colspan=2> <font size=1 face=Verdana><b>INFORMAÇÕES DE PAGAMENTO</b> </font></td>

            </tr>

          <tr>

            <td width=20%><font size=1 face=Verdana>Banco:</font></td>

            <td><font size=1 face=Verdana><b>$Banco</b></font></td>

          </tr>

          <tr>

            <td><font size=1 face=Verdana>Agência:</font></td>

            <td><font size=1 face=Verdana><b>$Agencia</b></font></td>

          </tr>

          <tr>

            <td><font size=1 face=Verdana>Conta Corrente: </font></td>

            <td><font size=1 face=Verdana><b>$Conta</b></font></td>

          </tr>

          <tr>

            <td><font size=1 face=Verdana>Cedente:</font></td>

            <td><font size=1 face=Verdana><b>$Cedente</b></font></td>

          </tr>

        </table>

        <font size=1 face=Verdana>";

 		}  

$mensagem.="		</font></td>

    </tr>

    <tr>

      <td align=center><font size=1 face=Verdana><img src=$URL/imagens/barra.gif width=100% height=5> Após a <b>confirmação do pagamento</b> seu pedido será imediatamente liberado para entrega! <br>

          <br>

<font size=1 face=Verdana>Após efetuado o pagamento envie um e-mail para $EmailSite informando o número do pedido <b>#$id_compra</b>.</font>          <img src=$URL/imagens/barra.gif width=100% height=5> </font></td>

    </tr>

  </table>

</center>

<font size=2 face=Verdana>

<p>Atenciosamente,<br>

Site: <a href=\"$URL\">$URL</a><br>

E-mail: <a href=\"mailto:$EmailSite\">$EmailSite</a><br>

</p></font>";

	mail("mjailton@gmail.com","Confirmação de Compra na $NomeSite","$mensagem","Content-type: text/html; charset=iso-8859-1\r\nFrom:mjailton@mjailton.com.br");
}
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
</body>
</html>
<?php 
 function inteirodata($data){
 	if ($data != ""){
	$data = substr($data,6,2)."/".substr($data,4,2)."/".substr($data,0,4);
	return $data;
	}
 }
?>