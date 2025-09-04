<?php

$host 		= "localhost";
$usuario 	= "root";
$senha 		= "";
	
	$db=mysql_connect($host,$usuario,$senha) or die("Erro: 001");
	mysql_select_db("godesigners_5",$db) or die("Erro: 002");





?>
