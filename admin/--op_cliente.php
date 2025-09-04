<?php  include "conexao.php";


	$txt_email = $_POST["txt_email"];
	$txt_senha = $_POST["txt_senha"];
	
	$txt_nome 		= $_POST["txt_nome"];
	$txt_endereco 	= $_POST["txt_endereco"];
	$txt_bairro 	= $_POST["txt_bairro"];
	$txt_cidade 	= $_POST["txt_cidade"];
	$txt_cep 		= $_POST["txt_cep"];
	$txt_uf 		= $_POST["txt_uf"];
	$txt_fone 		= $_POST["txt_fone"];

print "
    email = $txt_email 
	senha = $txt_senha 
	
	nome = $txt_nome 		
	endereco = $txt_endereco 	
	bairro = $txt_bairro 	
	cidade = $txt_cidade 	
	cep = $txt_cep 		
	uf = $txt_uf 		
	fone =$txt_fone 		
	";
	
	$sql="INSERT INTO cliente (id_cliente, cliente, email, senha, endereco, bairro, cidade,estado, cep,telefone) VALUES (NULL,'$txt_nome','$txt_email','$txt_senha','$txt_endereco','$txt_bairro','$txt_cidade','$txt_uf','$txt_cep','$txt_fone')";
	
	print $sql;
	mysql_query ($sql);
	 
	$id_cliente=mysql_result(mysql_query("SELECT * FROM cliente WHERE email='$txt_email'"),0,id_cliente);
	 
	$cliente[ID] 		= $id_cliente;
	$cliente[EMAIL]		= $_POST["txt_email"];
	$cliente[SENHA]		= $_POST["txt_senha"];	
	$cliente[NOME] 		= $_POST["txt_nome"];
	$cliente[ENDERECO] 	= $_POST["txt_endereco"];
	$cliente[BAIRRO] 	= $_POST["txt_bairro"];
	$cliente[CIDADE] 	= $_POST["txt_cidade"];
	$cliente[CEP] 		= $_POST["txt_cep"];
	$cliente[UF] 		= $_POST["txt_uf"];
	$cliente[FONE] 		= $_POST["txt_fone"];
	
	$_SESSION[cliente] = $cliente;
	
	//print "$sql";
	//mysql_query ($sql);
		
	//print "<script type = 'text/javascript'> location.href = 'index.php?link=1'</script>";


?>
