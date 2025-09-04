<?php
include "conexao.php";

$acao = $_POST["acao"];
$id = $_POST["id"];

$txt_idcategoria = $_POST["txt_idcategoria"];
$txt_idsubcategoria = $_POST["txt_idsubcategoria"];
$txt_produto = $_POST["txt_produto"];
$txt_foto = $_POST["txt_foto"];
$txt_preco = $_POST["txt_preco"];
$txt_descricao = $_POST["txt_descricao"];
$txt_lancamento = $_POST["txt_lancamento"];
$txt_destaque = $_POST["txt_destaque"];
$txt_anunciante = $_POST["txt_anunciante"];


if ($acao == "Inserir"){

	$sql= "INSERT INTO produto (id_categoria, id_subcategoria, produto, foto, preco, descricao, lancamento, destaque, anunciante) VALUES ('$txt_idcategoria', '$txt_idsubcategoria', '$txt_produto', '$txt_foto', '$txt_preco', '$txt_descricao', '$txt_lancamento', '$txt_destaque', '$txt_anunciante')";
	
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=6'</script>";
}

if ($acao==Alterar){

	$sql = "UPDATE produto SET
	id_categoria 	= '$txt_idcategoria'		,
	id_subcategoria = '$txt_idsubcategoria'	,
	produto 		= '$txt_produto'			,
	foto 			= '$txt_foto'				,
	preco 			= '$txt_preco'			,
	descricao 		= '$txt_descricao'		,
	lancamento 		= '$txt_lancamento'		,
	destaque 		= '$txt_destaque'	
	WHERE id_produto = '$id' ";
	mysql_query($sql) or die ("Erro:005 - Os dados não foram alterados");
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=6'</script>";

}

if ($acao == Excluir){

	$sql = "DELETE FROM produto WHERE id_produto = '$id' ";
	mysql_query($sql);
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=6'</script>";

}

?>