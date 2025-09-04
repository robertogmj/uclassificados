<?php  include "conexao.php";
session_start();
 ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>ComunidadeWEB - Loja Virtual do Curso</title>
<style type="text/css">
<!--
a:link {
	color: #666666;
	text-decoration: none;
}
a:visited {
	text-decoration: none;
	color: #666666;
}
a:hover {
	text-decoration: underline;
	color: #FF0000;
}
a:active {
	text-decoration: none;
}
-->
</style>
<link href="estilos.css" rel="stylesheet" type="text/css" />
</head>
<body background="imagens/fundo.jpg" topmargin="0">
<table width="790" height="105" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="663" height="18"><?php  include "cabecalho.php"; ?> </td>
  </tr>
   <tr>
    <td height="24" class="barra">&nbsp;      <?php  if (!isset($_SESSION[cliente][EMAIL])) echo "Usuário Não Logado"; else echo "seja bem vindo " .$_SESSION[cliente][NOME];?> </td>
  </tr>
     <tr>
     <td height="12"><img src="imagens/propaganda1.gif" width="725" height="85" /></td>
   </tr>
  <tr>
    <td height="26" valign="top"><table width="100%" cellpadding="0" cellspacing="0">
      <tr>
        <td width="16%" valign="top"><span class="lado2">
          <?php  include "menu.php"; ?>
        </span></td>
        <td width="84%" valign="top" class="lado2"><?php  
			
			$link = $_GET["link"];			
			
			$pag[1] = "home.php";
			$pag[2] = "categorias.php";
			$pag[3] = "pesquisa.php";
			$pag[4] = "frm_cliente.php";
			$pag[5] = "op_cliente.php";
			$pag[6] = "carrinho.php";
			$pag[7] = "faleconosco.php";
			$pag[8] = "op_usuario.php";
			$pag[9] = "logout.php";
			$pag[10] = "detalhes.php";
			$pag[11] = "registrar.php";
			$pag[12] = "finaliza.php";			
			$pag[14] = "frm_configuracao.php";
			$pag[15] = "finalizado.php";
			$pag[16] = "comprarealizada.php";
			
			
			
			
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
    <td height="18"><?php  include "rodape.php"; ?> </td>
  </tr>
  <tr>
    <td height="19"><a href="enviaemail.php"></a> </td>
  </tr>
</table>

</body>
</html>
