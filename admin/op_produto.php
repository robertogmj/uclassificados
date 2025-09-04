<?php
include "conexao.php";

$acao = $_POST["acao"];
$id = $_POST["id"];

$txt_idcategoria = $_POST["txt_idcategoria"];
$txt_idsubcategoria = $_POST["txt_idsubcategoria"];
$txt_produto = $_POST["txt_produto"];
$txt_foto 	 = $_POST["txt_foto"];
$txt_foto2   = $_POST["txt_foto2"];
$txt_foto3   = $_POST["txt_foto3"];
$txt_foto4   = $_POST["txt_foto4"];
$txt_foto5   = $_POST["txt_foto5"];
$txt_preco   = $_POST["txt_preco"];
$txt_descricao = $_POST["txt_descricao"];
$txt_lancamento = $_POST["txt_lancamento"];
$txt_destaque = $_POST["txt_destaque"];
$txt_anunciante = $_POST["txt_anunciante"];
$txt_ativo = $_POST["txt_ativo"];

$diapro = date("Y/m/d");

if ($acao == "Inserir"){

$nomearquivo = $_FILES['nome_arquivo']['name'];
$temporario	 = $_FILES['nome_arquivo']['tmp_name'];

if ($nomearquivo != "")
{

$nomefoto = "uclassificados";        
// Recebe concatenado o nome da pessoa + o tempo
$auxfoto = $nomefoto.time();
// Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
$fotogerada = substr(md5($auxfoto),0,10).".jpg";

$caminho  	 = "fotos/".$fotogerada;

// Pega extensão da imagem

	if (move_uploaded_file($temporario,$caminho)){
		$txt_foto = $fotogerada;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}




$nomearquivo2 = $_FILES['nome_arquivo2']['name'];
$temporario2	 = $_FILES['nome_arquivo2']['tmp_name'];

$nomefoto2 = "kokfefepkfekfoefkeofe";        
// Recebe concatenado o nome da pessoa + o tempo
$auxfoto2 = $nomefoto2.time();
// Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
$fotogerada2 = substr(md5($auxfoto2),0,10).".jpg";

$caminho2  	 = "fotos/".$fotogerada2;

if ($nomearquivo2 != "")
{
	if (move_uploaded_file($temporario2,$caminho2)){
		$txt_foto2 = $fotogerada2;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}

$nomearquivo3 = $_FILES['nome_arquivo3']['name'];
$temporario3	 = $_FILES['nome_arquivo3']['tmp_name'];

$nomefoto3 = "asdasdasdasdasd";        
// Recebe concatenado o nome da pessoa + o tempo
$auxfoto3 = $nomefoto3.time();
// Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
$fotogerada3 = substr(md5($auxfoto3),0,10).".jpg";

$caminho3  	 = "fotos/".$fotogerada3;

if ($nomearquivo3 != "")
{
	if (move_uploaded_file($temporario3,$caminho3)){
		$txt_foto3 = $fotogerada3;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}

$nomearquivo4 = $_FILES['nome_arquivo4']['name'];
$temporario4 = $_FILES['nome_arquivo4']['tmp_name'];

$nomefoto4 = "hjkhjkhjkhjkhjk";        
// Recebe concatenado o nome da pessoa + o tempo
$auxfoto4 = $nomefoto4.time();
// Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
$fotogerada4 = substr(md5($auxfoto4),0,10).".jpg";

$caminho4  	 = "fotos/".$fotogerada4;

if ($nomearquivo4 != "")
{
	if (move_uploaded_file($temporario4,$caminho4)){
		$txt_foto4 = $fotogerada4;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}

$nomearquivo5 = $_FILES['nome_arquivo5']['name'];
$temporario5	 = $_FILES['nome_arquivo5']['tmp_name'];

$nomefoto5 = "uioupuiouipuiouip";        
// Recebe concatenado o nome da pessoa + o tempo
$auxfoto5 = $nomefoto5.time();
// Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
$fotogerada5 = substr(md5($auxfoto5),0,10).".jpg";

$caminho5  	 = "fotos/".$fotogerada5;

if ($nomearquivo5 != "")
{
	if (move_uploaded_file($temporario5,$caminho5)){
		$txt_foto5 = $fotogerada5;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}


	$sql= "INSERT INTO produto (id_categoria, id_subcategoria, produto, foto, foto2, foto3, foto4, foto5, preco, descricao, lancamento, destaque, anunciante, ativo, datapro) VALUES ('$txt_idcategoria', '$txt_idsubcategoria', '$txt_produto', '$txt_foto', '$txt_foto2', '$txt_foto3', '$txt_foto4', '$txt_foto5', '$txt_preco', '$txt_descricao', '$txt_lancamento', '$txt_destaque', '$txt_anunciante', '$txt_ativo', '$diapro')";
	
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=6'</script>";
}

if ($acao==Alterar){

$nomearquivo = $_FILES['nome_arquivo']['name'];
$temporario	 = $_FILES['nome_arquivo']['tmp_name'];

$nomefoto = "rtyrtyrtyrtyrtyrty";        
// Recebe concatenado o nome da pessoa + o tempo
$auxfoto = $nomefoto.time();
// Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
$fotogerada = substr(md5($auxfoto),0,10).".jpg";

$caminho  	 = "fotos/".$fotogerada;

if ($nomearquivo != "")
{
	if (move_uploaded_file($temporario,$caminho)){
		$txt_foto = $fotogerada;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}

$nomearquivo2 = $_FILES['nome_arquivo2']['name'];
$temporario2	 = $_FILES['nome_arquivo2']['tmp_name'];

$nomefoto2 = "kokfefepkfekfoefkeofe";        
// Recebe concatenado o nome da pessoa + o tempo
$auxfoto2 = $nomefoto2.time();
// Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
$fotogerada2 = substr(md5($auxfoto2),0,10).".jpg";

$caminho2  	 = "fotos/".$fotogerada2;

if ($nomearquivo2 != "")
{
	if (move_uploaded_file($temporario2,$caminho2)){
		$txt_foto2 = $fotogerada2;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}

$nomearquivo3 = $_FILES['nome_arquivo3']['name'];
$temporario3	 = $_FILES['nome_arquivo3']['tmp_name'];

$nomefoto3 = "asdasdasdasdasd";        
// Recebe concatenado o nome da pessoa + o tempo
$auxfoto3 = $nomefoto3.time();
// Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
$fotogerada3 = substr(md5($auxfoto3),0,10).".jpg";

$caminho3  	 = "fotos/".$fotogerada3;

if ($nomearquivo3 != "")
{
	if (move_uploaded_file($temporario3,$caminho3)){
		$txt_foto3 = $fotogerada3;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}

$nomearquivo4 = $_FILES['nome_arquivo4']['name'];
$temporario4 = $_FILES['nome_arquivo4']['tmp_name'];

$nomefoto4 = "hjkhjkhjkhjkhjk";        
// Recebe concatenado o nome da pessoa + o tempo
$auxfoto4 = $nomefoto4.time();
// Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
$fotogerada4 = substr(md5($auxfoto4),0,10).".jpg";

$caminho4  	 = "fotos/".$fotogerada4;

if ($nomearquivo4 != "")
{
	if (move_uploaded_file($temporario4,$caminho4)){
		$txt_foto4 = $fotogerada4;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}

$nomearquivo5 = $_FILES['nome_arquivo5']['name'];
$temporario5	 = $_FILES['nome_arquivo5']['tmp_name'];

$nomefoto5 = "uioupuiouipuiouip";        
// Recebe concatenado o nome da pessoa + o tempo
$auxfoto5 = $nomefoto5.time();
// Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
$fotogerada5 = substr(md5($auxfoto5),0,10).".jpg";

$caminho5  	 = "fotos/".$fotogerada5;

if ($nomearquivo5 != "")
{
	if (move_uploaded_file($temporario5,$caminho5)){
		$txt_foto5 = $fotogerada5;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}


	$sql = "UPDATE produto SET
	id_categoria 	= '$txt_idcategoria'		,
	id_subcategoria = '$txt_idsubcategoria'	,
	produto 		= '$txt_produto'		,
	foto 			= '$txt_foto'			,
	foto2 			= '$txt_foto2'			,
	foto3			= '$txt_foto3'			,
	foto4 			= '$txt_foto4'			,
	foto5 			= '$txt_foto5'			,
	preco 			= '$txt_preco'			,
	descricao 		= '$txt_descricao'		,
	lancamento 		= '$txt_lancamento'		,
	destaque 		= '$txt_destaque'		,
	ativo 			= '$txt_ativo'	
	WHERE id_produto = '$id' ";
	mysql_query($sql) or die ("Erro:005 - Os dados não foram alterados");
	
	 
		$sqlanuncli= "SELECT * FROM produto WHERE id_produto = '$id' AND DATE_ADD(datapro, INTERVAL 5 DAY) < NOW()";		
		$resultadoanuncli = mysql_query($sqlanuncli);
		$linhaanuncli = mysql_fetch_array($resultadoanuncli);		
		
		$anuncliid	= $linhaanuncli[id_produto];
		$anunclidata	= $linhaanuncli[datapro];
		
		if ($anuncliid != "") {
	
	$sqlactold = "UPDATE produto SET
	datapro 			= '$diapro'	
	WHERE id_produto = '$id' ";
	
	mysql_query($sqlactold);

		}
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=6'</script>";
		
}

if ($acao == Excluir){

	$sql = "DELETE FROM produto WHERE id_produto = '$id' ";
	mysql_query($sql);
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=6'</script>";

}

?>

<?php
// include da classe m2brimagem
include('funcao/m2brimagem.class.php');
// instancia objeto m2brimagem
$oImg = new m2brimagem();
// define diretórios
$diretorio = 'fotos/';
$dir_thumbs = $diretorio;
// varre diretório com as imagens originais
$arquivos = scandir($diretorio);
// lista arquivos do diretório
// e pega somente os de extensão jpg ou jpeg
foreach($arquivos as $arquivo) {
	if(eregi(".", $arquivo)) {
		// "carrega" arquivo
		$oImg->carrega($diretorio.$arquivo);
		$valida = $oImg->valida();
		if ($valida == 'OK') {
			// redimensiona
			$oImg->redimensiona(400,400);
			// salva no diretório das miniaturas
			$oImg->grava($dir_thumbs.$arquivo,100);
		}
	}
}
exit;
?>
