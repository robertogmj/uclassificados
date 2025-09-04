<?php

include "conexao.php";



$destaque   	= $_GET["destaque"];

$lancamento		= $_GET["lancamento"];



?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>Untitled Document</title>

<style type="text/css">

<!--

.style1 {

	font-family: Arial, Helvetica, sans-serif;

	font-weight: bold;

	color: #FFFFFF;

	font-size: 16px;

}

.style2 {color: #999999}

.style3 {color: #333333}

-->

</style>

</head>



<body>

<table width="100%" border="0" cellspacing="0" cellpadding="0">

  <tr>

    <td height="21" class="cat_cat"><div align="center" class="style1">

	<?php if ($destaque =="S")

	{

		$complemento = " AND p.destaque='S'"; 

		echo "Lista de Anuncios em Destaque";

	}

	else

	{

		$complemento = " AND p.lancamento='S'"; 

		echo "Lista de Anuncios em Lançamento";

	}

	?></div></td>

  </tr>

  <tr>

    <td><table width="100%" border="0" cellspacing="2" cellpadding="0">

      <tr>

        <td width="8%" class="tarja"><strong>C&oacute;digo</strong></td>

        <td width="35%" class="tarja"><strong>Categoria/Subcategoria</strong></td>

        <td width="29%" class="tarja"><strong>Anuncio</strong></td>

        <td width="15%" class="tarja"><strong>Pre&ccedil;o</strong></td>

        <td colspan="2" class="tarja"><div align="center"><strong>A&ccedil;&atilde;o</strong></div></td>

        </tr>

		

		<?php 

			$sql = "SELECT p.*, c.*, s.* FROM produto p, categoria c, subcategoria s WHERE p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria $complemento ORDER BY p.produto";

			//echo $sql;

			$qry = mysql_query($sql);

			while ($linha = mysql_fetch_array($qry)){	

		?>

      <tr>

        <td align="center" class="paginacao style3"><?php echo $linha[id_produto]; ?></td>

        <td class="paginacao style3"><?php echo $linha[categoria]."/".$linha[subcategoria]; ?></td>

        <td class="paginacao style3"><?php echo $linha[produto]; ?></td>

        <td align="center" class="paginacao style3"><?php echo $linha[preco]; ?></td>

        <td width="5%" align="center" class="paginacao"><a href="principal.php?link=7&amp;acao=Alterar&amp;id=<?php echo $linha[id_produto]; ?>"><img src="imagens/alterar.gif" width="16" height="16" border="0" /></a></td>

        <td width="8%" align="center" class="paginacao"><a href="principal.php?link=7&amp;acao=Excluir&amp;id=<?php echo $linha[id_produto]; ?>"><img src="imagens/excluir.gif" width="16" height="16" border="0" /></a></td>

      </tr>

	  <?php } ?>

      <tr>

        <td colspan="4">&nbsp;</td>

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

