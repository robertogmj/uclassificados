<?php include "conexao.php";
$NomeSite = "lojavirtual.comunidadeweb.com.br";
$URL = "www.lojavirtual.comunidadeweb.com.br";
$EmailSite = "ramek@comunidadeweb.com.br";
$email = "ramek@comunidadeweb.com.br";
$data = date("Ymd");

$id_pedido = $_SESSION["id_pedido"];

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

	  	$sql = mysql_query("select p.*, c.* from produto p, carrinho c where p.id_produto = c.id_produto and c.id_pedido ='".$_SESSION["id_pedido"]."'");
			  $total= 0;
			  $i=0;
			  while ($coluna = mysql_fetch_array($sql)) { 
			  $i++;
			  	$subtotal 	 = $coluna[preco]* $coluna[qtde] ;
				$total 		 = $total + $subtotal;
				$codprod[$i] = $coluna[id_produto];
				

$mensagem.="

        <tr>

		  <td width=51% height=25><font size=1 face=Verdana>".$coluna[produto]."</font></td>

          <td width=8% height=25 align=center><font size=1 face=Verdana>".$coluna[produto]."</font></td>

          <td width=19% height=25 align=right><font size=1 face=Verdana>R$ ".number_format($coluna[preco],2,',','.')."</font></td>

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

        <font size=1 face=Verdana>	</font></td>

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

Site: <a href=\"$URL\">$site</a><br>

E-mail: <a href=\"mailto:$email\">$email</a><br>

</p></font>";

mail($_SESSION[cliente][EMAIL],"Confirmação de Compra na $nome","$mensagem","Content-type: text/html; charset=iso-8859-1\r\nFrom:$nome<$email>");

function inteirodata($data){
 	if ($data != ""){
	$data = substr($data,6,2)."/".substr($data,4,2)."/".substr($data,0,4);
	return $data;
	}
 }
 
 
 print "<script type = 'text/javascript'> location.href = 'index.php?link=16&id_pedido=$id_pedido'</script>";
?>