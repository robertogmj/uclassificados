<?php
include "conexao.php";

$acao 	= $_POST["acao"];
$id		= $_POST["id"];
$id_pergunta	 	= $_POST["id_pergunta"];
$txt_resposta 		= $_POST["txt_resposta"];
$txt_totalvotos		= $_POST["txt_totalvotos"];


if ($acao == "Inserir")
{
	$sql = "INSERT INTO resposta (id_pergunta, resposta) VALUES ('$id_pergunta','$txt_resposta')";
	//echo $sql;
	
	mysql_query($sql) or die ("não foi possível inserir os dados");
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=22'</script>";

}

if ($acao==Alterar)
{
	$sql = "UPDATE resposta SET 
	id_pergunta = '$id_pergunta',
	resposta = '$txt_resposta'
	 WHERE id_resposta = '$id' ";
	//echo $sql;
	
	mysql_query($sql) or die ("não foi possível alterar os dados");

	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=22'</script>";

	
}

if ($acao == Excluir)
{
	mysql_query("UPDATE pergunta SET totalgeral = totalgeral - '$txt_totalvotos' WHERE id_pergunta = '$id_pergunta' ");
	
	
	$sql = "DELETE FROM resposta WHERE id_resposta = '$id'";
	mysql_query($sql);

	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=22'</script>";
	
	
}

?>