<?php
include "conexao.php";

$acao 	= $_POST["acao"];
$id		= $_POST["id"];

$txt_pergunta 	= $_POST["txt_pergunta"];
$txt_ativo 		= $_POST["txt_ativo"];

if ($acao == "Inserir")
{
	mysql_query("UPDATE pergunta SET ativo = 'N'");
	
	$sql = "INSERT INTO pergunta (pergunta, ativo) VALUES ('$txt_pergunta', 'S')";
	mysql_query($sql) or die ("não foi possível inserir os dados".mysql_error());
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=20'</script>";

}

if ($acao==Alterar)
{
	
	if ($txt_ativo =='S')
	{
		mysql_query("UPDATE pergunta SET ativo = 'N'");
	}
	$sql = "UPDATE pergunta SET pergunta = '$txt_pergunta', ativo = '$txt_ativo' WHERE id_pergunta = '$id' ";
	mysql_query($sql) or die ("não foi possível alterar os dados");

	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=20'</script>";

	
}

if ($acao == Excluir)
{
	//Exclui todas as resposta da pergunta
	mysql_query("DELETE FROM resposta WHERE id_pergunta = '$id'");
	
	$sql = "DELETE FROM pergunta WHERE id_pergunta = '$id'";
	mysql_query($sql);

	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=20'</script>";
	
	
}

?>