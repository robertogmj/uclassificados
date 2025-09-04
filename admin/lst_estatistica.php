<?php 

session_start();



$nomecliente = $_SESSION[cliente][NOME];



?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>Untitled Document</title></head>



<body>

<table width="100%" border="0" cellspacing="0" cellpadding="0">

  <tr>

    <td class="cat_cat"><div align="center"><strong>Estatisticas de Anuncios </strong></div></td>

  </tr>

  <tr>

    <td><table width="100%" border="0" cellspacing="2" cellpadding="0">

      <tr>

        <td width="8%" class="tarja"><strong>C&oacute;digo</strong></td>

       <td width="80%" align="center" class="tarja"><strong>Anuncio</strong></td>

        <td width="14%" align="center" class="tarja"><strong>Visitas</strong></td>

        </tr>

		

		<?php
		
		if ($_SESSION["txt_user"] == Administrador){

			$sql = "SELECT * FROM estatistica WHERE contagem > 0 ORDER BY contagem DESC";

		}if ($_SESSION["txt_user"] == Registrado){
		
			$sql2 = "SELECT p.*, c.*, s.* FROM produto p, categoria c, subcategoria s WHERE p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria and anunciante = '$nomecliente' ORDER BY p.produto";
			
	$resultado2 = mysql_query($sql2);
	$anunstat = mysql_fetch_array($resultado2);
		
	$titanun		= $anunstat[produto];

			$sql = "SELECT * FROM estatistica WHERE contagem > 0 and anuncio = '$titanun' ORDER BY contagem DESC";

		}

		

		//echo $sql;

			$qry = mysql_query($sql);

			while ($linha = mysql_fetch_array($qry)){	

		?>

      <tr>

        <td align="center" class="meio"><?php echo $linha[id_cont]; ?></td>

        <td class="meio"><?php echo $linha[anuncio]; ?></td>

        <td align="center" class="meio"><?php echo $linha[contagem]; ?></td>
  

      </tr>

	  <?php } ?>

      <tr>

        <td colspan="4">&nbsp;</td>

        <td colspan="2"><div align="right"></div></td>

        </tr>

    </table></td>

  </tr>

  <tr>

    <td>&nbsp;</td>

  </tr>

</table>

</body>

</html>

