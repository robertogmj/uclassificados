<?php  include "conexao.php";
session_start();
$pagina = $_POST["pagina"];
if ($pagina =="") {
	$pagina =1;
}
$acao 	= $_POST["acao"];
$id		= $_POST["id"];

	$txt_nome 		= $_POST["txt_nome"];
	$txt_login 		= $_POST["txt_login"];
	$txt_email		= $_POST["txt_email"];
	$txt_senha		= $_POST["txt_senha"];
	$txt_endereco 	= $_POST["txt_endereco"];
	$txt_bairro 	= $_POST["txt_bairro"];
	$txt_cidade 	= $_POST["txt_cidade"];
	$txt_cep 		= $_POST["txt_cep"];
	$txt_uf 		= $_POST["txt_uf"];
	$txt_fone 		= $_POST["txt_fone"];
	$txt_sexo		= $_POST["txt_sexo"];
	$txt_foto 		= $_POST["txt_foto"];
	$txt_cpf 		= $_POST["txt_cpf"];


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
 	
	$sql = "INSERT INTO cliente (nome, login, logo, cpf, email, senha, endereco, bairro, cidade, uf, cep, fone,sexo) VALUES ('$txt_nome', '$txt_login', '$txt_foto', '$txt_cpf',  '$txt_email','$txt_senha','$txt_endereco','$txt_bairro','$txt_cidade','$txt_uf','$txt_cep','$txt_fone','$txt_sexo')";
	//print $sql;
	mysql_query($sql) or die ("não foi possível inserir dados".mysql_error());	
	echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=4'>
			<script type \"text/JavaScript\">
				alert(\"Registro cadastrado com sucesso\");
			</script>"; 
	} 
	
	
	else {
	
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
