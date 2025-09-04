<?php  include "conexao.php";
session_start();
 ?>
 
 <?php
 
		$sqltipcli= "SELECT * FROM cliente WHERE clipct='FREE' ORDER BY RAND()";		
		$resultadotipcli = mysql_query($sqltipcli);
		$linhatipcli = mysql_fetch_array($resultadotipcli);		
		
		$tipclinome	= $linhatipcli[nome];
		$tipclitipo	= $linhatipcli[clipct];
		
		$sqlanuncli= "SELECT * FROM produto WHERE anunciante='$tipclinome' AND ativo='S' AND DATE_ADD(datapro, INTERVAL 5 DAY) < NOW() ORDER BY RAND()";		
		$resultadoanuncli = mysql_query($sqlanuncli);
		$linhaanuncli = mysql_fetch_array($resultadoanuncli);		
		
		$anuncliid	= $linhaanuncli[id_produto];
		$anunclidata	= $linhaanuncli[datapro];
		
		if ($anuncliid != "") {
	
	$sqlnulold = "UPDATE produto SET
	ativo 			= 'N'	
	WHERE id_produto = '$anuncliid' ";
	
	mysql_query($sqlnulold);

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
<title>Ururau Classificados - O maior portal de anuncios </title>
<link href="css/estilo.css" rel="stylesheet" type="text/css" />
<link href="estilos.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="css/lightbox.css" type="text/css" media="screen" /> 
<script type="text/javascript" src="js/prototype.js"></script>
<script type="text/javascript" src="js/scriptaculous.js?load=effects,builder"></script>
<script type="text/javascript" src="js/lightbox.js"></script>
<div id="div_principal">
<?php  include "cabecalho.php"; ?>
<?php  include "menu.php"; ?>
<div id="home_conteudo"><?php  
			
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
			$pag[17] = "resultado.php";
			$pag[18] = "logoff.php";
			$pag[19] = "indexsair.php";
			$pag[20] = "action_contato.php";
			$pag[21] = "perfilanunciante.php";
			$pag[22] = "pag_funciona.php";
			$pag[23] = "mudarsenha.php";	
			
			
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
	
		?>       
</div>
</div>
<?php  include "rodape.php"; ?>
</body>
</html>
