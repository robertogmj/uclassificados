<?php 

session_start();



$txt_login = $_SESSION["txt_login"];

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link href="estilo.css" rel="stylesheet" type="text/css" />
<link href="../estilos.css" rel="stylesheet" type="text/css" />
</head>

<body>
<div id="div_cabecalho">
<div id="tit_painel">Painel de Controle</div>
<div id="infosbarras">
<div id="barra_userinfo"><strong>&nbsp;&nbsp;&nbsp;login: </strong><?php echo $_SESSION[cliente][NOME]; ?> - <?php echo $_SESSION["txt_user"]; ?></div>
<div id="barra_data"><strong>Data: </strong>
<?php 

					$dia_da_semana = array("domingo", "segunda", "ter&ccedil;a", "quarta", "quinta", "sexta", "s&aacute;bado");				
					$num_dia = date(w);
					$dia_extenso = $dia_da_semana[$num_dia];
			
				echo $dia_extenso." ,".date("d/m/Y");?>

                 - <b> hora: </b> <?php echo date("H:i"); ?> - <b> IP: </b> <?php echo getenv("REMOTE_ADDR");	?>
</div>
<div id="barra_voltar"><a href="../index.php">Voltar ao Uclassificados</a></div>
</div>
</div>
</html>

