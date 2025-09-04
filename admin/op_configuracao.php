<?php  include "conexao.php";



	$txt_nome 		= $_POST["txt_nome"];
	$txt_endereco 	= $_POST["txt_endereco"];
	$txt_bairro 	= $_POST["txt_bairro"];
	$txt_cidade 	= $_POST["txt_cidade"];
	$txt_cep 		= $_POST["txt_cep"];
	$txt_uf 		= $_POST["txt_uf"];
	$txt_fone 		= $_POST["txt_fone"];
	$txt_cnpj 		= $_POST["txt_cnpj"];
	$txt_titulo 	= $_POST["txt_titulo"];
	$txt_email 		= $_POST["txt_email"];



	$sql= "UPDATE configuracao SET 
	
	nome_empresa 	= '$txt_nome',
	endereco 		= '$txt_endereco',
	bairro 			= '$txt_bairro',
print "$sql";
	mysql_query ($sql);
		
	print "<script type = 'text/javascript'> location.href = 'principal.php?link=13'</script>";


?>
