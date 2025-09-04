<?php
include "conexao.php";
require_once('phpmailer/class.phpmailer.php');

$id = $_GET["id"];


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

<strong>ID_Cliente: </strong><?php echo $cliid; ?> <BR />
<strong>Nome: </strong><?php echo $clinome; ?> <BR />
<strong>Email: </strong><?php echo $cliemail; ?> <BR />
<strong>Bairro: </strong><?php echo $clibairro; ?> <BR />
<strong>Cidade: </strong><?php echo $clicidade; ?> <BR />
<strong>UF: </strong><?php echo $cliuf; ?> <BR />
<strong>FONE: </strong><?php echo $clifone; ?> <BR />


<strong>ID Produto: </strong><?php echo $id_produto; ?> <BR />
<strong>Produto: </strong><?php echo $produto; ?> <BR /> 
<strong>Anunciante: </strong><?php echo $anunome; ?> <BR /> 
<strong>Anunciante Email: </strong><?php echo $anuemail; ?> <BR /> 


<!-- ********************* CODIGO PHP MAILER ************************************************ -->

<?php

/*apenas dispara o envio da mensagem caso houver/existir $_POST['enviar']*/
if (isset($_POST['enviar']))

{
/*digite os destinatarios separados por virgula*/
$destinatarios = $anunome;
/*usuario ou nome completo da conta criada em sua hospedagem, como por exemplo teste@seudominio*/
$usuario = 'roberto@godesigners.com.br';
/*senha da conta de email acima*/
$senha = 'crypter@1408';
/*nome do destinatario no qual receberá a mensagem*/
$nomeDestinatario = 'UClassificados';

/*abaixo as veriaveis principais, que devem conter em seu formulario*/
$nome = $clinome;
$email = $cliemail;
$telefone = $clifone;
$cidade = $clicidade;
$estado = $cliestado;

$_POST['mensagem'] = nl2br($_POST['mensagem']);

/***********************************A PARTIR DAQUI NAO ALTERAR************************************/
foreach ($_POST as $dados['me1'] => $dados['me2'])

{

$dados['me3'][] = '<b>'.$dados['me1'].'</b>: '.$dados['me2'];

}

$dados['me3'] = '<hr><h4>Mensagem do site</h4>'.implode('<br>', $dados['me3']).'<hr>';

$dados['email'] = array('usuario' => $usuario, 'senha' => $senha, 'servidor' => 'smtp.'.substr(strstr($usuario, '@'), 1), 'nome' => $nome, 'nomeDestinatario' => $nomeDestinatario, 'email' => $email, 'assunto' => $assunto, 'telefone' => $telefone, 'cidade' => $cidade, 'estado' => $estado, 'mensagem' => $dados['me3']);

ini_set('php_flag mail_filter', 0);

$conexao = fsockopen($dados['email']['servidor'], 587, $errno, $errstr, 10);
fgets($conexao, 512);

$dados['destinatarios'] = explode(',', $destinatarios);

foreach ($dados['destinatarios'] as $dados['1'])

{

$dados['destinatarios']['RCPTTO'][] = '< '.$dados['1'].' >';
$dados['destinatarios']['TO'][] = $dados['1'];

}

$dados['cabecalho'] = array('EHLO ' => $dados['email']['servidor'], 'AUTH LOGIN', base64_encode($dados['email']['usuario']), base64_encode($dados['email']['senha']), 'MAIL FROM: ' => '< '.$dados['email']['usuario'].' >', 'RCPT TO:' => $dados['destinatarios']['RCPTTO'], 'DATA', 'MIME-Version: ' => '1.0', 'Content-Type: text/html; charset=iso-8859-1', 'Date: ' => date('r',time()), 'From: ' => array($dados['email']['nome'].' ' => '< '.$dados['email']['usuario'].' >'), 'To:' => array($dados['email']['nomeDestinatario'].' ' => $dados['destinatarios']['TO']), 'Reply-To: ' => $dados['email']['resposta'],'Subject: ' => $dados['email']['assunto'], 'mensagem' => $dados['email']['mensagem'], 'QUIT');

foreach ($dados['cabecalho'] as $dados['2'] => $dados['3'])

{

if (is_array($dados['3']))

{

foreach ($dados['3'] as $dados['4'] => $dados['5'])

{

$dados['4'] = empty($dados['4']) ? '' : $dados['4'];
$dados['5'] = empty($dados['5']) ? '' : $dados['5'];

$dados['4'] = is_numeric($dados['4']) ? '' : $dados['4'];

if (is_array($dados['5']))

{

$dados['5'] = "< ".implode(', ', $dados['5'])." >";

}

fwrite($conexao, $dados['2'].$dados['4'].$dados['5']."
", 512).'<br>';
fgets($conexao, 512);

}

}

else

{

$dados['2'] = empty($dados['2']) ? '' : $dados['2'];
$dados['3'] = empty($dados['3']) ? '' : $dados['3'];

$dados['2'] = is_numeric($dados['2']) ? '' : $dados['2'];

if ($dados['2'] == 'Subject: ')

{

fwrite($conexao, $dados['2'].$dados['3']."\r\n", 512).'<br>';
fwrite($conexao, "\r\n", 512).'<br>';
fgets($conexao, 512);

}

elseif ($dados['2'] == 'mensagem')

{

fwrite($conexao, $dados['3']."\r\n.\r\n").'<br>';
fgets($conexao);

}

else

{

fwrite($conexao, $dados['2'].$dados['3']."\r\n", 512).'<br>';
fgets($conexao, 512);

}

}

}

fclose($conexao);

}

?>

