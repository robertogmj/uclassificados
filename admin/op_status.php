<?php  include "conexao.php";

$acao 	= $_POST["acao"];
$id		= $_POST["id"];

$txt_status = $_POST["txt_status"];


if ( $acao=="Inserir" ) 
{
	
	$sql = "INSERT INTO status (status) VALUES ('$txt_status')";
	mysql_query($sql) or die ("não foi possível inserir dados");
	
	print "<script type = 'text/javascript'> location.href = 'principal.php?link=11'</script>";
}

if ($acao==Alterar ) 
{
	$sql= "UPDATE status SET status='$txt_status' WHERE id_status = $id";
	mysql_query ($sql);	
	print "<script type = 'text/javascript'> location.href = 'principal.php?link=11'</script>";
}

if ($acao==Excluir) 

{
	if ($id!="1"){
   $sql = "DELETE FROM status WHERE id_status = $id"; 	

   mysql_query($sql);   
   echo "<script type = 'text/javascript'> location.href = 'principal.php?link=11'</script>";
  }
  else
  {
   echo "<script type = 'text/javascript'> location.href = 'principal.php?link=11'</script>";
  	
  }
}

?>
