<?php
include "admin/conexao.php";

$id_pergunta	= $_POST["id_pergunta"];
$id_resposta	= $_POST["opcao"];
	

	//alterar a pergunta
	$sql = "UPDATE pergunta SET totalgeral = totalgeral + 1 WHERE id_pergunta = '$id_pergunta' ";
	mysql_query($sql) or die ("não foi possível alterar os dados");

	//alterar a Resposta
	$sql2 = "UPDATE resposta SET totalvotos = totalvotos + 1 WHERE id_resposta = '$id_resposta' ";
	//echo $sql2;
	
	mysql_query($sql2) or die ("não foi possível alterar os dados");

	
	
	echo "
		<META HTTP-EQUIV=REFRESH CONTENT = '0;URL=index.php?link=1'>
		<script type \"text/javascript\">
			alert(\"Voto realizado com sucesso, Obrigado pelo seu voto\");
		</script>";

?>