<?php include "conexao.php"; 

$sql   = "select * from lj_categorias";
$dados = mysql_query($sql) ;
$linha =0;

while ($linha < mysql_num_rows($dados)) 
{
	echo mysql_result($dados,$linha, categoria);
	echo "<br>";
	$linha += 1;
}
?>
