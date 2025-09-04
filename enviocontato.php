<?php
include "conexao.php";
require_once('phpmailer/class.phpmailer.php');

	$txt_nome 		= $_POST["txt_nome"];
	$txt_email		= $_POST["txt_email"];
	$txt_fone 		= $_POST["txt_fone"];
	$txt_msn		= $_POST["txt_msn"];

	$phpmail = new PHPMailer();
 
    $phpmail->IsSMTP(); // envia por SMTP
    $phpmail->Host = "mail.classificados.ururau.com.br"; // SMTP servers
    $phpmail->SMTPAuth = true; // Caso o servidor SMTP precise de autenticação
    $phpmail->Username = "contato@classificados.ururau.com.br"; // SMTP username
    $phpmail->Password = "1965"; // SMTP password
 
    $phpmail->IsHTML(true);
 
    $phpmail->From = "contato@classificados.ururau.com.br";
    $phpmail->FromName = "UClassificados";
 
 	$phpmail->AddAddress("contato@classificados.ururau.com.br");
    $phpmail->Subject = "Fale Conosco UClassificados";
	$phpmail->Body .= "Você recebeu uma mensagem através da pagina Fale Conosco abaixo os dados do Cliente ea mensagem enviada. <br /><br />";
	$phpmail->Body .= "Nome: $txt_nome <br /><br />";
	$phpmail->Body .= "Email: $txt_email <br />";
    $phpmail->Body .= "Telefone: $txt_fone <br />";
	$phpmail->Body .= "Mensagem: $txt_msn <br />";
  
    $send = $phpmail->Send();

 	echo "<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=1'>
			<script type \"text/JavaScript\">
				alert(\"Sua mensagem foi enviada com sucesso para nossa equipe. Em breve entraremos em contato. Obrigado.\");
			</script>"; 
			
?>