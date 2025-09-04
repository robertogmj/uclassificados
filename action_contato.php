<?php
include "conexao.php";
require_once('phpmailer/class.phpmailer.php');

$id = $_GET["id"];

if($_SESSION[cliente][NOME] != ""){

		$sql= "SELECT c.*, p.*	FROM categoria c, produto p WHERE c.id_categoria=p.id_categoria and p.id_produto='$id'";		
		$resultado = mysql_query($sql);
		$linha = mysql_fetch_array($resultado);
		
		$id_produto = $linha[id_produto];
		$categoria 	= $linha[categoria];
		$produto 	= $linha[produto];
		$foto		= $linha[foto];
		$foto2		= $linha[foto2];
		$foto3		= $linha[foto3];
		$foto4		= $linha[foto4];
		$foto5		= $linha[foto5];
		$preco		= $linha[preco];
		$estoque	= $linha[estoque];
		$descricao	= $linha[descricao];
		$anunciante	= $linha[anunciante];
		
		/************ Estatisticas **************/
		
		
		$sql5= "SELECT * FROM estatistica WHERE '$produto'=anuncio";		
		$resultado2 = mysql_query($sql5);
		$estat = mysql_fetch_array($resultado2);
		$id_cont 	= $estat[id_cont];
		$anuncio 	= $estat[anuncio];
		$contagem	= $estat[contagem];
		
	
		if($anuncio == ""){
		
		$contagem	= "1";
		$anuncio 	= $produto;
		
		$sql5 = "INSERT INTO estatistica (anuncio, contagem) VALUES ('$anuncio', '$contagem')";
		
		mysql_query($sql5);
		
		}else{
		
		$contagem++;
		
		$sql5 = "UPDATE estatistica SET contagem='$contagem' WHERE '$id_cont'=id_cont";
		
		mysql_query($sql5);
		
		}
		
		/************ Estatisticas **************/
		
		$sql2= "SELECT * FROM cliente WHERE nome = '".$_SESSION[cliente][NOME]."'";		
		$resultado2 = mysql_query($sql2);
		$clinha = mysql_fetch_array($resultado2);
		
		$clinome		= $clinha[nome];
		$cliid 			= $clinha[id_cliente];
		$cliemail	 	= $clinha[email];
		$clibairro 		= $clinha[bairro];
		$clicidade	 	= $clinha[cidade];
		$cliuf 			= $clinha[uf];
		$clifone 		= $clinha[fone];
		
	
		$sql3= "SELECT * FROM cliente WHERE nome='$anunciante'";		
		$resultado3 = mysql_query($sql3);
		$alinha = mysql_fetch_array($resultado3);
		
		$anunome		= $alinha[nome];
		$anuid 			= $alinha[id_cliente];
		$anuemail	 	= $alinha[email];			

?>

<div align="center">
  <p><img src="images/logohoruclassificados.jpg" alt="" /> </p>
  <p>Sua solicitação está sendo enviada ao Anunciante...
    <!-- ********************* CODIGO PHP MAILER ************************************************ -->
    <?php

    $phpmail = new PHPMailer();
 
    $phpmail->IsSMTP(); // envia por SMTP
    $phpmail->Host = "mail.classificados.ururau.com.br"; // SMTP servers
    $phpmail->SMTPAuth = true; // Caso o servidor SMTP precise de autenticação
    $phpmail->Username = "contato@classificados.ururau.com.br"; // SMTP username
    $phpmail->Password = "1965"; // SMTP password
 
    $phpmail->IsHTML(true);
 
    $phpmail->From = "contato@classificados.ururau.com.br";
    $phpmail->FromName = "UClassificados";
 
    $phpmail->AddAddress($anuemail);
    $phpmail->Subject = "Anuncio UClassificados";
	$phpmail->Body .= "Seu anuncio no Uclassificados tem um interessado, abaixo você verá os dados para entrar em contato com seu cliente. <br /><br />";
	$phpmail->Body .= "Anuncio: $produto <br /><br />";
	$phpmail->Body .= "Nome: $clinome <br />";
    $phpmail->Body .= "E-mail: $cliemail <br />";
    $phpmail->Body .= "Telefone: $clifone <br />";
	$phpmail->Body .= "Cidade: $clicidade <br />";
	$phpmail->Body .= "UF: $cliuf <br /><br /><br />"; 
	$phpmail->Body .= "Continue anunciando no Uclassificados e encontre seus clientes.";
	   
 
    $send = $phpmail->Send();
 
?>

    <?php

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
    $phpmail->Subject = "Anuncio UClassificados";
	$phpmail->Body .= "O cliente entrou em contato com o anunciante através do Uclassificados. <br /><br />";
	$phpmail->Body .= "Cliente interessado: ";
	$phpmail->Body .= "Nome: $clinome <br />";
    $phpmail->Body .= "E-mail: $cliemail <br />";
    $phpmail->Body .= "Telefone: $clifone <br />";
	$phpmail->Body .= "Cidade: $clicidade <br />";
	$phpmail->Body .= "UF: $cliuf <br /><br /><br />"; 
	$phpmail->Body .= "Anunciante: ";
	$phpmail->Body .= "Nome: $anunome <br />";
    $phpmail->Body .= "E-mail: $anuemail <br />";
    $phpmail->Body .= "Anuncio: $produto <br />";	   
 
    $send = $phpmail->Send();
 
?>

    <?php

    $phpmail = new PHPMailer();
 
    $phpmail->IsSMTP(); // envia por SMTP
    $phpmail->Host = "mail.classificados.ururau.com.br"; // SMTP servers
    $phpmail->SMTPAuth = true; // Caso o servidor SMTP precise de autenticação
    $phpmail->Username = "contato@classificados.ururau.com.br"; // SMTP username
    $phpmail->Password = "1965"; // SMTP password
 
    $phpmail->IsHTML(true);
 
    $phpmail->From = "contato@classificados.ururau.com.br";
    $phpmail->FromName = "UClassificados";
 
    $phpmail->AddAddress($cliemail);
    $phpmail->Subject = "Anuncio UClassificados";
	$phpmail->Body .= "O Anunciante recebeu sua solicitação de contato e em breve ele entrará em contato com você. <br /><br />";
	$phpmail->Body .= "Anuncio: $produto <br /><br />";
	$phpmail->Body .= "Anunciante: $anunome <br />";
    $phpmail->Body .= "E-mail: $anuemail <br />"; 
 
    $send = $phpmail->Send();
	
	echo "<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=1'>
			<script type \"text/JavaScript\">
				alert(\"Sua solicitação de contato foi enviada ao anunciante com sucesso, em breve ele entrará em contato com você, Obrigado por usar o Uclassificados e esperamos sempre sua visita.\");
			</script>"; 
 

}else{ 

echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=4'>
			<script type \"text/JavaScript\">
				alert(\"Você precisa estar logado para entrar em contato com o anunciante, digite seu login e senha ou realize seu cadastro.\");
			</script>"; 

}

?>


    </p>
</div>
