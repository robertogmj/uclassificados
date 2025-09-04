<?php  include "conexao.php" ;

$txt_email = $_POST["txt_email"];
$rd_news = $_POST["rd_news"];


if ($rd_news == "cadastra"){

	$sql_cons = mysql_query("SELECT * FROM newsletter WHERE email ='$txt_email'");
	$cont = mysql_num_rows($sql_cons);
	if ($cont > 0 )
	{		echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=1'>
			<script type \"text/JavaScript\">
				alert(\"este email já foi cadastrado\");
			</script>"; 
	}
	else
	{	
		$sql=  mysql_query("INSERT INTO newsletter (email) VALUE ('$txt_email')"); 	
		echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=1'>
			<script type \"text/JavaScript\">
				alert(\"Email inserido com sucesso\");
			</script>"; 
		}

}
	
if ($rd_news == "descadastra"){
	$sql=mysql_query("DELETE FROM newsletter WHERE email = '$txt_email'");
	echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=1'>
			<script type \"text/JavaScript\">
				alert(\"Email excluido com sucesso\");
			</script>"; 
}

?>