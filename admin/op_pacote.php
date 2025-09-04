<?php
include "conexao.php";

$acao = $_POST["acao"];
$id = $_POST["id"];

$txt_pacote 		= $_POST["txt_pacote"];
$txt_limite 		= $_POST["txt_limite"];

if ($acao == "Inserir"){

	$sql= "INSERT INTO pacote (pacote, limite) VALUES ('$txt_pacote', '$txt_limite')";
	
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=29'</script>";
}

if ($acao==Alterar){

	$sql = "UPDATE pacote SET pacote='$txt_pacote', limite='$txt_limite' WHERE '$id'=id_pct";
		

	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=29'</script>";
		
}


if ($acao == Excluir){

	$sql = "DELETE FROM pacote WHERE id_pct = '$id' ";
	mysql_query($sql);
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=29'</script>";

}

?>