<?php  include "conexao.php";
session_start();
unset($_SESSION["txt_login"]);
unset($_SESSION["txt_senha"]);
echo "
<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=4'>
<script type \"text/JavaScript\">
alert(\"Você saiu de nosso sistema com sucesso, agora já pode fechar o navegador com segurança. Esperamos vê-lo em breve por aqui.\");
</script>";
print "<script type = 'text/javascript'> location.href = 'index.php'</script>";
 ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Ururau Classificados - O maior portal de anuncios</title>
<link href="css/estilo.css" rel="stylesheet" type="text/css" />

<link href="estilos.css" rel="stylesheet" type="text/css" />
</head>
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
<?php  include "rodape.php"; ?>
</body>
</html>
