<?php 
session_start();

$ver_sessao_email = $_SESSION["sessao_email"];
$ver_sessao_senha = $_SESSION["sessao_senha"];

if (isset($_SESSION["sessao_email"]) && isset($_SESSION["sessao_senha"])) {
		
		print "$ver_sessao_email<br>";
		print "$ver_sessao_senha<br>";
}
else
{
print "você não tem permissão para acessa esta página";
}

?>
<a href="acesso.php"> logar </a> <br>
<a href="destruir.php"> logout </a> 
