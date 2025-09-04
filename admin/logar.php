<?php include "conexao.php"; 



session_start();



?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">



<html xmlns="http://www.w3.org/1999/xhtml">



<head>



<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />



<title>UClassificados</title>



</head>







<body>



<?php 



$txt_login = mysql_escape_string($_POST["txt_login"]);

$txt_senha = mysql_escape_string($_POST["txt_senha"]); 





 $sql = "SELECT * FROM administracao where login ='$txt_login' and senha= '$txt_senha'";



 $resultado = mysql_query($sql);



 



 if ( mysql_num_rows($resultado) > 0)



 {



 	$_SESSION["txt_login"] = $txt_login;



	$_SESSION["txt_senha"] = $txt_senha;

	

	$_SESSION["txt_user"] = Administrador;

	

	print "<script type = 'text/javascript'> location.href = 'principal.php?link=1'</script>";

	

	$linha = mysql_fetch_array($resultado);

 			 	

	$cliente[NOME]		=	$linha[nome];

	

	$_SESSION[cliente] = $cliente;



 } else {



	unset($_SESSION["txt_login"]);



	unset($_SESSION["txt_senha"]);

	

	$sql = "SELECT * FROM cliente where login ='$txt_login' and senha= '$txt_senha'";



 	$resultado = mysql_query($sql);





		if ( mysql_num_rows($resultado) > 0)



 			{



 			$_SESSION["txt_login"] = $txt_login;



			$_SESSION["txt_senha"] = $txt_senha;

			

			$_SESSION["txt_user"] = Registrado;

			

			$linha = mysql_fetch_array($resultado);

 			 	

			$cliente[ID]		=	$linha[id_cliente];

			$cliente[NOME]		=	$linha[nome];

			$cliente[EMAIL]		=	$linha[email];		

			$cliente[SENHA]		=	$linha[senha];		

			$cliente[ENDERECO]	=	$linha[endereco]; 	

			$cliente[BAIRRO]		=	$linha[bairro]; 	

			$cliente[CIDADE]		=	$linha[cidade] ;	

			$cliente[CEP]		=	$linha[cep] ;		

			$cliente[UF]		=	$linha[uf] ;		

			$cliente[FONE]		=	$linha[fone];
			
			$cliente[TIPO]		=	$linha[clipct];  	

	

			$_SESSION[cliente] = $cliente;	



			print "<script type = 'text/javascript'> location.href = '../index.php?link=1'</script>";

	

			}else{



			unset($_SESSION["txt_login"]);



			unset($_SESSION["txt_senha"]);

			

			echo "

			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=4'>

			<script type \"text/JavaScript\">

				alert(\"Login ou senha não encontrado, tente novamente\");

			</script>";



 			print "<script type = 'text/javascript'> location.href = 'index.php'</script>";



 			}



 }



?>



</body>



</html>



