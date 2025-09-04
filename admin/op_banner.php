<?php
include "conexao.php";

$acao 	= $_POST["acao"];
$id		= $_POST["id"];

$txt_nomearquivo = $_POST["txt_nomearquivo"];
$txt_descricao	 = $_POST["txt_descricao"];
$txt_ativo	 = $_POST["txt_ativo"];
$txt_site	 = $_POST["txt_site"];

//Upload

$nomearquivo = $_FILES['arquivo']['name'];
$temporario	 = $_FILES['arquivo']['tmp_name'];

$caminho  	 = "banner/".$nomearquivo;

if ($nomearquivo != "")
{
	if (move_uploaded_file($temporario,$caminho)){
		$txt_nomearquivo = $nomearquivo;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}

if ($acao == "Inserir")
{
	$sql = "INSERT INTO banner (nomearquivo, descricao, ativo, site) VALUES ('$nomearquivo','$txt_descricao', '$txt_ativo', '$txt_site')";
	mysql_query($sql) or die ("não foi possível inserir os dados");
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=24'</script>";

}

if ($acao==Alterar)
{
	if ($nomearquivo == ""){
	$sql = "UPDATE banner SET nomearquivo = '$txt_nomearquivo', descricao = '$txt_descricao', site = '$txt_site', ativo = '$txt_ativo'  WHERE id_banner = '$id' ";
	mysql_query($sql) or die ("não foi possível alterar os dados");

	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=24'</script>";
	}else{
	$sql = "UPDATE banner SET nomearquivo = '$nomearquivo', descricao = '$txt_descricao', site = '$txt_site',ativo = '$txt_ativo'  WHERE id_banner = '$id' ";
	mysql_query($sql) or die ("não foi possível alterar os dados");

	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=24'</script>";
	}
	
}

if ($acao == Excluir)
{
	$sql = "DELETE FROM banner WHERE id_banner = '$id'";
	mysql_query($sql);

	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=24'</script>";
	
	
}

?>