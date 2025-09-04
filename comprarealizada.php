<?php 
$id_pedido =$_GET["id_pedido"];

session_unregister("TotalProdutos");
session_unregister("ValorTotal");
session_unregister("id_pedido");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<table width="100%"  border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td align="center"><img src="imagens/barra.gif" width="100%" height="5" /> Ap&oacute;s a <b>confirma&ccedil;&atilde;o do pagamento</b> seu pedido ser&aacute; imediatamente liberado para entrega! <br />
        <br />
      Detalhes e informa&ccedil;&otilde;es sobre a sua compra j&aacute; foram enviadas para seu e-mail.<br />
      O n&uacute;mero do seu pedido &eacute; <b>#<?php  echo $id_pedido; ?></b>, anote-o em um local seguro<br />
      Sua sess&atilde;o ser&aacute; finalizada e todos os produtos do seu Carrinho de Compras ser&atilde;o removidos.<br />
    <img src="imagens/barra.gif" width="100%" height="5" /> </td>
  </tr>
</table>
</body>
</html>
