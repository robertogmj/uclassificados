<?php

include "conexao.php";
require_once('phpmailer/class.phpmailer.php');

session_start();
$pagina = $_POST["pagina"];
if ($pagina =="") {
	$pagina =1;
}
$acao 	= $_POST["acao"];
$id		= $_POST["id"];

	$txt_nome 		= $_POST["tx_nome"];
	$txt_login 		= $_POST["txt_login"];
	$txt_email		= $_POST["tx_email"];
	$txt_senha		= $_POST["tx_senha"];
	$txt_endereco 	= $_POST["tx_endereco"];
	$txt_bairro 	= $_POST["tx_bairro"];
	$txt_cidade 	= $_POST["tx_cidade"];
	$txt_cep 		= $_POST["tx_cep"];
	$txt_uf 		= $_POST["tx_uf"];
	$txt_fone 		= $_POST["tx_fone"];
	$txt_sexo		= $_POST["tx_sexo"];
	$txt_foto 		= $_POST["tx_foto"];
	$txt_cpf 		= $_POST["txt_cpf"];
	$txt_pacote		= $_POST["txtpacote"];
	$txt_tipopct	= $_POST["txttipopct"];
	
if ( $acao=="Inserir" ) 
{

	$tem = @mysql_result(mysql_query("SELECT * FROM cliente WHERE cpf='$txt_cpf'"),0,email);
	if (!$tem) { 
 	
	$sql = "INSERT INTO cliente (nome, login, logo, cpf, email, senha, endereco, bairro, cidade, uf, cep, fone, sexo, clipct, clitipo) VALUES ('$txt_nome', '$txt_login', '$txt_foto', '$txt_cpf',  '$txt_email','$txt_senha','$txt_endereco','$txt_bairro','$txt_cidade','$txt_uf','$txt_cep','$txt_fone','$txt_sexo', '$txt_pacote', '$txt_tipopct')";
	//print $sql;
	mysql_query($sql) or die ("não foi possível inserir dados".mysql_error());
	
	$phpmail = new PHPMailer();
 
    $phpmail->IsSMTP(); // envia por SMTP
    $phpmail->Host = "mail.classificados.ururau.com.br"; // SMTP servers
    $phpmail->SMTPAuth = true; // Caso o servidor SMTP precise de autenticação
    $phpmail->Username = "contato@classificados.ururau.com.br"; // SMTP username
    $phpmail->Password = "1965"; // SMTP password
 
    $phpmail->IsHTML(true);
 
    $phpmail->From = "contato@classificados.ururau.com.br";
    $phpmail->FromName = "UClassificados";
 
   	$phpmail->AddAddress($txt_email);
    $phpmail->Subject = "UClassificados";
	$phpmail->Body .= "Seu cadastro no Uclassificados foi realizado com sucesso abaixo você verá os seus dados de acesso ao site. <br /><br />";
	$phpmail->Body .= "Nome: $txt_nome <br />";
	$phpmail->Body .= "Login: $txt_login <br />";
    $phpmail->Body .= "E-mail: $txt_email <br />";
	$phpmail->Body .= "Senha: $txt_senha <br />";
  
    $send = $phpmail->Send();	

	echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=4'>
			<script type \"text/JavaScript\">
				alert(\"Registro cadastrado com sucesso, você receberá sua senha de acesso em seu e-mail\");
			</script>";
	
	}else {
	
	//localizando o id do cliente cadastrado
	$sql = "SELECT * FROM cliente where cpf ='$txt_cpf'";
 	$resultado = mysql_query($sql);
 	$linha = mysql_fetch_array($resultado);
	
 if ( mysql_num_rows($resultado) > 0)
 {
 	
	echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=4'>
			<script type \"text/JavaScript\">
				alert(\"Já existe um cliente cadastrado com este CPF, por favor faça o seu login\");
			</script>";
			
	/*$cliente[ID]		=	$linha[id_cliente];
	$cliente[NOME]		=	$linha[nome];
	$cliente[LOGIN]		=	$linha[login];
	$cliente[EMAIL]		=	$linha[email];		
	$cliente[SENHA]		=	$linha[senha];		
	$cliente[ENDERECO]	=	$linha[endereco]; 	
	$cliente[BAIRRO]	=	$linha[bairro]; 	
	$cliente[CIDADE]	=	$linha[cidade] ;	
	$cliente[CEP]		=	$linha[cep] ;		
	$cliente[UF]		=	$linha[uf] ;		
	$cliente[FONE]		=	$linha[fone]; 	
	
	$_SESSION[cliente] = $cliente;*/
	
	}	
}
}

if ($acao==NovaSenha) 
{

	$txt_email		= $_POST["tx_email"];
	
	if ($txt_email != ""){
	
	$nome = "uclassificados";        
    // Recebe concatenado o nome da pessoa + o tempo
    $aux = $nome.time();
    // Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
    $txt_senha = substr(md5($aux),0,8);

	$sql = "UPDATE cliente SET
	senha 		= '$txt_senha'	
	WHERE email = '$txt_email' ";
	mysql_query($sql) or die ("Erro:005 - Os dados não foram alterados");
	
	$phpmail = new PHPMailer();
 
    $phpmail->IsSMTP(); // envia por SMTP
    $phpmail->Host = "mail.classificados.ururau.com.br"; // SMTP servers
    $phpmail->SMTPAuth = true; // Caso o servidor SMTP precise de autenticação
    $phpmail->Username = "contato@classificados.ururau.com.br"; // SMTP username
    $phpmail->Password = "1965"; // SMTP password
 
    $phpmail->IsHTML(true);
 
    $phpmail->From = "contato@classificados.ururau.com.br";
    $phpmail->FromName = "UClassificados";
 
   	$phpmail->AddAddress($txt_email);
    $phpmail->Subject = "UClassificados - Nova Senha";
	$phpmail->Body .= "Você solicitou uma nova senha de acesso ao Uclassificados. Abaixo você verá sua nova senha. <br /><br />";
    $phpmail->Body .= "E-mail: $txt_email <br />";
	$phpmail->Body .= "Senha: $txt_senha <br />";
  
    $send = $phpmail->Send();	

	echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=4'>
			<script type \"text/JavaScript\">
				alert(\"Alteração da sua senha realizada com sucesso, no seu email você receberá sua nova senha\");
			</script>";
	}
	else{
	echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=4'>
			<script type \"text/JavaScript\">
				alert(\"Desculpe mas o email informado não foi localizado\");
			</script>";
	}
}

	

if ($acao==Alterar ) 
{
	$sql= "UPDATE lj_categorias SET categoria='$txt_categoria' WHERE id_categoria = $id";
	mysql_query ($sql);	
	print "<script type = 'text/javascript'> location.href = 'principal.php?link=2'</script>";
}

if ($acao==Excluir) 

{
	$sql = "DELETE FROM lj_categorias WHERE id_categoria = $id"; 	

   mysql_query($sql);   
   print "<script type = 'text/javascript'> location.href = 'principal.php?link=2'</script>";
  
}

?>