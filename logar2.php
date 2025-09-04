<?php include "conexao.php"; 
session_start();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
</head>

<body>
<?php 
$pagina	   = $_POST["pagina"];
$txt_email = $_POST["txt_email"];
$txt_senha = $_POST["txt_senha"];

 $sql = "SELECT * FROM cliente where email ='$txt_email' and senha= '$txt_senha'";
 //echo $sql;
 
 $resultado = mysql_query($sql);
 $linha = mysql_fetch_array($resultado);
 
 if ( mysql_num_rows($resultado) > 0)
 {
 	
	$cliente[ID]		=	$linha[id_cliente];
	$cliente[NOME]		=	$linha[cliente];
	$cliente[EMAIL]		=	$linha[email];		
	$cliente[SENHA]		=	$linha[senha];		
	$cliente[ENDERECO]	=	$linha[endereco]; 	
	$cliente[BAIRRO]	=	$linha[bairro]; 	
	$cliente[CIDADE]	=	$linha[cidade] ;	
	$cliente[CEP]		=	$linha[cep] ;		
	$cliente[UF]		=	$linha[uf] ;		
	$cliente[FONE]		=	$linha[fone]; 	
	
	$_SESSION[cliente] = $cliente;
	
		
	print "<script type = 'text/javascript'> location.href = 'index.php?link=$pagina'</script>";
 }
 else
 {
	unset($_SESSION["txt_login"]);
	unset($_SESSION["txt_senha"]);
		echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=4'>
			<script type \"text/JavaScript\">
				alert(\"Login ou senha não encontrado, tente novamente\");
			</script>"; 
			
 	
 
 }
?>
</body>
</html>
