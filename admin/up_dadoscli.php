<?php 
include "conexao.php";
session_start();


	$txt_nome 		= $_POST["txt_nome"];
	$txt_senha		= $_POST["txt_senha"];
	$txt_endereco 	= $_POST["txt_endereco"];
	$txt_bairro 	= $_POST["txt_bairro"];
	$txt_cidade 	= $_POST["txt_cidade"];
	$txt_cep 		= $_POST["txt_cep"];
	$txt_uf 		= $_POST["txt_uf"];
	$txt_fone 		= $_POST["txt_fone"];
	$txt_sexo		= $_POST["txt_sexo"];
	$txt_logo		= $_POST["txt_logo"];
	
	$logo_parceiro = $_FILES['logo_parceiro']['name'];
	$temporario	 = $_FILES['logo_parceiro']['tmp_name'];

	$caminho  	 = "logos/".$logo_parceiro;

	if ($logo_parceiro != "")
	{
		if (move_uploaded_file($temporario,$caminho)){
		$txt_logo = $logo_parceiro;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}

	$sql = "UPDATE cliente SET
	nome		 	= '$txt_nome'		,
	senha			= '$txt_senha'	,
	endereco 		= '$txt_endereco'		,
	bairro 			= '$txt_bairro'			,
	logo			= '$txt_logo'			,
	cidade 			= '$txt_cidade'			,
	CEP				= '$txt_cep'			,
	uf 				= '$txt_uf'			,
	fone 			= '$txt_fone'			,
	sexo 			= '$txt_sexo'			
	WHERE nome = '".$_SESSION[cliente][NOME]."'";
	mysql_query($sql) or die ("Erro:005 - Os dados não foram alterados");
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=27'</script>";


?>
