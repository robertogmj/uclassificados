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

$nomearquivo = $_FILES['nome_arquivo']['name'];
$temporario	 = $_FILES['nome_arquivo']['tmp_name'];

$caminho  	 = "imagens/".$nomearquivo;

if ($nomearquivo != "")
{
	if (move_uploaded_file($temporario,$caminho)){
		$txt_foto = $nomearquivo;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}

	$tem = @mysql_result(mysql_query("SELECT * FROM cliente WHERE email='$txt_email'"),0,email);
	if (!$tem) { 
 	
	$sql = "INSERT INTO cliente (nome, login, logo, cpf, email, senha, endereco, bairro, cidade, uf, cep, fone, sexo, clipct, clitipo) VALUES ('$txt_nome', '$txt_login', '$txt_foto', '$txt_cpf',  '$txt_email','$txt_senha','$txt_endereco','$txt_bairro','$txt_cidade','$txt_uf','$txt_cep','$txt_fone','$txt_sexo', '$txt_pacote', '$txt_tipopct')";
	//print $sql;
	mysql_query($sql) or die ("não foi possível inserir dados".mysql_error());
	
	$phpmail = new PHPMailer();
 
    $phpmail->IsSMTP(); // envia por SMTP
    $phpmail->Host = "mail.godesigners.com.br"; // SMTP servers
    $phpmail->SMTPAuth = true; // Caso o servidor SMTP precise de autenticação
    $phpmail->Username = "roberto@godesigners.com.br"; // SMTP username
    $phpmail->Password = "crypter@1408"; // SMTP password
 
    $phpmail->IsHTML(true);
 
    $phpmail->From = "roberto@godesigners.com.br";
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
	$sql = "SELECT * FROM cliente where email ='$txt_email'";
 	$resultado = mysql_query($sql);
 	$linha = mysql_fetch_array($resultado);
	
 if ( mysql_num_rows($resultado) > 0)
 {
 	
	echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=4'>
			<script type \"text/JavaScript\">
				alert(\"Já existe um cliente cadastrado com este email, por favor faça o seu login\");
			</script>";
			
 }else{	
	//localizando o id do cliente cadastrado
	$sql2 = "SELECT * FROM cliente where cpf ='$txt_cpf'";
 	$resultado2 = mysql_query($sql2);
 	$linha2 = mysql_fetch_array($resultado2);
	
 if ( mysql_num_rows($resultado2) > 0)
 {
 	
	echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=4'>
			<script type \"text/JavaScript\">
				alert(\"Já existe um cliente cadastrado com este CPF, por favor faça o seu login\");
			</script>";
			
}else{
	
	//localizando o id do cliente cadastrado
	$sql3 = "SELECT * FROM cliente where login ='$txt_login'";
 	$resultado3 = mysql_query($sql3);
 	$linha3 = mysql_fetch_array($resultado3);
	
 if ( mysql_num_rows($resultado3) > 0)
 {
 	
	echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=4'>
			<script type \"text/JavaScript\">
				alert(\"Já existe um cliente cadastrado com este Login, escolha outro Login\");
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