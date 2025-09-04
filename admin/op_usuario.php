<?php  include "conexao.php";

$acao 	= $_POST["acao"];
$id		= $_POST["id"];


	$nome = $_POST["txt_nome"];
	$email = $_POST["txt_email"];
	$login = $_POST["txt_login"];
	$senha = $_POST["txt_senha"];


if ( $acao=="Inserir" ) 
{
	
	$sql = "INSERT INTO administracao (nome, email, login, senha) VALUES ('$nome', '$email','$login','$senha')";
	mysql_query($sql) or die ("não foi possível inserir dados");
	
	print "<script type = 'text/javascript'> location.href = 'principal.php?link=6'</script>";
}

if ($acao==Alterar ) 
{
	$sql= "UPDATE administracao SET 
	
	nome ='$nome',
	email = '$email',
	login = '$login',
	senha='$senha' WHERE id_adm = $id";
	mysql_query ($sql)or die ("não foi possível alterar os dados");	
	print "<script type = 'text/javascript'> location.href = 'principal.php?link=6'</script>";
}

if ($acao==Excluir) 

{
	$sql = "DELETE FROM administracao WHERE id_adm = $id"; 	

   mysql_query($sql) or die ("não foi possível excluir os dados"); ;   
   print "<script type = 'text/javascript'> location.href = 'principal.php?link=6'</script>";
  
}

?>
