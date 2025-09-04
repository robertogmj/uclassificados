<?php include "conexao.php";

session_start();

if (!isset($_SESSION["txt_login"]) and !isset($_SESSION["txt_senha"])) 

{

  	print "<script type = 'text/javascript'> location.href = '../index.php'</script>";

}

 ?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<script type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-7944492-10']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

</script>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>UClassificados.com.br - Painel de Controle</title>

<link href="../css/estilo.css" rel="stylesheet" type="text/css" />
<link href="../estilos.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="../css/lightbox.css" type="text/css" media="screen" /> 
<script type="text/javascript" src="../js/prototype.js"></script>
<script type="text/javascript" src="../js/scriptaculous.js?load=effects,builder"></script>
<script type="text/javascript" src="../js/lightbox.js"></script>

<style type="text/css">

<!--

a:link {

	color: #990000;

	text-decoration: none;

}

a:visited {

	color: #006699;

	text-decoration: none;

}

a:hover {

	color: #FF9900;

	text-decoration: none;

}

a:active {

	text-decoration: none;

	color: #999999;

}

-->

</style>

<link href="estilo.css" rel="stylesheet" type="text/css" />

</head>

<body>

<table width="99%" border="0" align="center" cellpadding="0" cellspacing="0">

  <tr>

    <td><table width="750" border="0" align="center" cellpadding="0" cellspacing="2">

      <tr>

        <td colspan="2" bgcolor="#FFFFFF"><?php include "cabecalho.php"; ?>

        </td>

      </tr>

      <tr>

        <td width="143" valign="top" bgcolor="#FFFFFF" class="meio"><p>

            <?php include "menu.php"; ?>

        </p></td>

        <td width="607" valign="top" bgcolor="#FFFFFF" class="meio"><table width="100%" border="0" cellspacing="0" cellpadding="0">

            <tr>

              <td align="left" valign="top"><?php 

			

			$link = $_GET["link"];			

			

			$pag[1] = "home.php";
			$pag[2] = "lst_categoria.php";
			$pag[3] = "frm_categoria.php";
			$pag[4] = "lst_subcategoria.php";
			$pag[5] = "frm_subcategoria.php";
			$pag[6] = "lst_produto.php";
			$pag[7] = "frm_produto.php";
			$pag[8] = "lst_produtobusca.php";
			$pag[9] = "lst_produtoporcategoria.php";
			$pag[10] = "lst_produtodestaque.php";
			$pag[11] = "lst_status.php";
			$pag[12] = "frm_status.php";
			$pag[13] = "lst_vendashoje.php";
			$pag[14] = "vendasdetalhe.php";
			$pag[15] = "frm_pedido.php";
			$pag[16] = "lst_todasvendas.php";
			$pag[17] = "lst_vendasporperiodo.php";
			$pag[18] = "lst_vendasporstatus.php";
			$pag[19] = "lst_vendasporcliente.php";
			$pag[20] = "lst_pergunta.php";
			$pag[21] = "frm_pergunta.php";
			$pag[22] = "lst_resposta.php";
			$pag[23] = "frm_resposta.php";
			$pag[24] = "lst_banner.php";
			$pag[25] = "frm_banner.php";
			$pag[26] = "logoff.php";
			$pag[27] = "frm_dadoscli.php";
			$pag[28] = "lst_estatistica.php";
			$pag[29] = "lst_pacote.php";
			$pag[30] = "frm_pacote.php";
			$pag[31] = "lst_cliente.php";
			$pag[32] = "frm_cliente.php";
			$pag[33] = "lst_produto_date.php";
			$pag[34] = "lst_produto_olds.php";

			

			

			

			if (!empty ($link)) //Se a variavel link n&atilde;o estiver vazia

			{

				if (file_exists($pag[$link])) //se o arquivo existir 

				{

					include $pag[$link]; // inclua o arquivo

				}

				else

				{

					

					include "home.php";

				}

			}

			else

			{

				include "home.php";

			}

			

			

		?></td>

            </tr>

        </table></td>

      </tr>

      <tr>

        <td colspan="2" bgcolor="#FFFFFF"><?php include "rodape.php"; ?>

        </td>

      </tr>

    </table></td>

  </tr>

</table>

</body>

</html>

