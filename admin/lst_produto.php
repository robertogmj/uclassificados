<?php 

session_start();

	$nomecliente = $_SESSION[cliente][NOME];

	$sqlclianuns 		= mysql_query("SELECT * FROM produto WHERE anunciante = '$nomecliente'");
	
	$contclianuns = mysql_num_rows($sqlclianuns);
	
	$sql2= "SELECT * FROM cliente WHERE nome = '".$_SESSION[cliente][NOME]."'";		
	$resultado2 = mysql_query($sql2);
	$clinha = mysql_fetch_array($resultado2);
		
	$clinome		= $clinha[nome];
	$clipct 		= $clinha[clipct];
	
	
	$sql3= "SELECT * FROM pacote WHERE pacote = '$clipct'";  
	$resultado3 = mysql_query($sql3);
	$clinha3 = mysql_fetch_array($resultado3);
		
	$clpacote		= $clinha3[pacote];
	$cllimite 		= $clinha3[limite];	
	
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>Untitled Document</title>

</head>



<body>

<table width="100%" border="0" cellspacing="0" cellpadding="0">

  <tr>

    <td class="cat_cat"><div align="center"><strong>Lista Geral de Anuncios </strong></div></td>

  </tr>

  <tr>

    <td><table width="100%" border="0" cellspacing="2" cellpadding="0">

      <tr>

        <td width="8%" class="tarja"><strong>C&oacute;digo</strong></td>

        <td width="39%" align="center" class="tarja"><strong>Categoria/Subcategoria</strong></td>

        <td width="26%" align="center" class="tarja"><strong>Produto</strong></td>

        <td width="14%" align="center" class="tarja"><strong>Pre&ccedil;o</strong></td>

        <td colspan="2" class="tarja"><div align="center"><strong>A&ccedil;&atilde;o</strong></div></td>

        </tr>

		

		<?php

		if ($_SESSION["txt_user"] == Administrador){

			$sql = "SELECT p.*, c.*, s.* FROM produto p, categoria c, subcategoria s WHERE p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria ORDER BY p.produto";

		}if ($_SESSION["txt_user"] == Registrado){

			$sql = "SELECT p.*, c.*, s.* FROM produto p, categoria c, subcategoria s WHERE p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria and anunciante = '$nomecliente' ORDER BY p.produto";

		}

			//echo $sql;

			$qry = mysql_query($sql);

			while ($linha = mysql_fetch_array($qry)){	

		?>

      <tr>

        <td align="center" class="meio"><?php echo $linha[id_produto]; ?></td>

        <td class="meio"><?php echo $linha[categoria]."/".$linha[subcategoria]; ?></td>

        <td class="meio"><?php echo $linha[produto]; ?></td>

        <td align="center" class="meio"><?php echo $linha[preco]; ?></td>

        <td width="6%" align="center" class="meio"><a href="principal.php?link=7&amp;acao=Alterar&amp;id=<?php echo $linha[id_produto]; ?>"><img src="imagens/alterar.gif" width="16" height="16" border="0" /></a></td>

        <td width="7%" align="center" class="meio"><a href="principal.php?link=7&amp;acao=Excluir&amp;id=<?php echo $linha[id_produto]; ?>"><img src="imagens/excluir.gif" width="16" height="16" border="0" /></a></td>

      </tr>

	  <?php } ?>

      <tr>

        <td colspan="4">Você já criou: <?php echo $contclianuns; ?> Anuncios no total de: <?php echo $cllimite; ?> permitidos em seu pacote <?php echo $clpacote; ?></td>

        <td colspan="2"><div align="right"><a href="principal.php?link=7"><img src="imagens/inserir.gif" width="55" height="16" border="0" /></a></div></td>

        </tr>

    </table></td>

  </tr>

  <tr>

    <td>&nbsp;</td>

  </tr>

</table>

</body>

</html>

