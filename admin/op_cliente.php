<?php
include "conexao.php";

$acao = $_POST["acao"];
$id = $_POST["id"];

$txt_tipo		= $_POST["txttipo"];
$txt_pct	 	= $_POST["txtpacote"];
$txt_cliente 	= $_POST["txt_cliente"];
$txt_login 	 	= $_POST["txt_login"];
$txt_email   	= $_POST["txt_email"];
$txt_cpf  	 	= $_POST["txt_cpf"];
$txt_endereco   = $_POST["txt_endereco"];
$txt_bairro   	= $_POST["txt_bairro"];
$txt_cidade   	= $_POST["txt_cidade"];
$txt_uf 		= $_POST["txt_uf"];
$txt_cep 		= $_POST["txt_cep"];
$txt_sexo 		= $_POST["txt_sexo"];
$txt_fone 		= $_POST["txt_fone"];


if ($acao == "Inserir"){

	$sql= "INSERT INTO cliente (clitipo, clipct, nome, login, email, cpf, endereco, bairro, cidade, uf, cep, sexo, fone) VALUES ('$txt_tipo', '$txt_pct', '$txt_cliente', '$txt_login', '$txt_email', '$txt_cpf', '$txt_endereco', '$txt_bairro', '$txt_cidade', '$txt_uf', '$txt_cep', '$txt_sexo', '$txt_fone')";
	
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=31'</script>";
}

if ($acao==Alterar){

	$sql = "UPDATE cliente SET
	clitipo 		= '$txt_tipo'		,
	clipct	   		= '$txt_pct'	,
	nome 			= '$txt_cliente'		,
	login 			= '$txt_login'			,
	email 			= '$txt_email'			,
	cpf				= '$txt_cpf'			,
	endereco 		= '$txt_endereco'			,
	bairro 			= '$txt_bairro'			,
	cidade 			= '$txt_cidade'			,
	uf 				= '$txt_uf'		,
	cep 			= '$txt_cep'		,
	sexo 			= '$txt_sexo'		,
	fone 			= '$txt_fone'	
	WHERE id_cliente = '$id' ";
	mysql_query($sql) or die ("Erro:005 - Os dados não foram alterados");
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=31'</script>";

}

if ($acao == Excluir){

	$sql = "DELETE FROM cliente WHERE id_cliente = '$id' ";
	mysql_query($sql);
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=31'</script>";

}

?>