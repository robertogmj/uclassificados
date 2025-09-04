<?php

session_start();



$nomecliente = $_SESSION[cliente][NOME];

	

$txt_valor  = $_POST["txt_valor"];

$rb_tipo	= $_POST["rb_tipo"];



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

	font-size: 14px;

	color:#FFFFFF;

}

-->

</style>

<link href="estilo.css" rel="stylesheet" type="text/css" />

<style type="text/css">

<!--

.style2 {

	color: #666666;

	font-weight: bold;

}

.style4 {color: #666666; font-weight: bold; font-size: 12px; }

-->

</style>

</head>



<body>

<table width="99%" border="0" cellspacing="2" cellpadding="0">

  <tr>

    <td colspan="2">

      <table width="100%" border="0" cellspacing="0" cellpadding="0">

        <tr>

          <td class="cat_cat"><form id="form1" name="form1" method="post" action="">

            <table width="100%" border="0" cellspacing="0" cellpadding="0">

              <tr>

                <td width="31%">&nbsp;</td>

                <td width="20%">&nbsp;</td>

                <td width="26%">&nbsp;</td>

                <td width="23%">&nbsp;</td>

              </tr>

              <tr>

                <td><div align="right"><strong>Digite o valor</strong>&nbsp;&nbsp; </div></td>

                <td width="20%"><input name="txt_valor" type="text" id="txt_valor" value="<?php echo $txt_valor ?>" /></td>

                <td width="26%"><input type="submit" name="Submit" value="Buscar" />

                  <input name="consultando" type="hidden" id="consultando" value="S" />

                  <input name="frm" type="hidden" id="frm" value="S" /></td>

                <td width="23%">&nbsp;</td>

              </tr>

              <tr>

                <td>&nbsp;</td>

                <td><input name="rb_tipo" type="radio" value="comeca" checked="checked" />

                  come&ccedil;a com </td>

                <td><input name="rb_tipo" type="radio" value="contem" />

                  cont&eacute;m</td>

                <td>&nbsp;</td>

              </tr>

            </table>

                    </form>          </td>

        </tr>

      </table>

	  	  	<?php 

			if ($txt_valor !="")

			{ 

				if ($rb_tipo == "comeca")

				{

					$complemento = " AND p.produto LIKE '$txt_valor%' ";					

				}

				else

				{

					$complemento = " AND p.produto LIKE '%$txt_valor%' ";	

				}	?>

      <div align="center"><strong>

      <h3>lista de anuncios</h3>

      </strong>

       

    </div></td>

  </tr>

  <tr>

  

  <tr>

    <td colspan="2" class="meio"><table width="100%" border="0" cellspacing="2" cellpadding="0">

      <tr>

        <td colspan="5" class="style1"><table width="100%" border="0" cellspacing="0" cellpadding="0">

          <tr>

            <td width="47%" height="25" class="cat_cat"><div align="center"><strong>Categorias / subcategoria&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </strong></div>

              <div align="center"></div>

              </td>

            <td width="29%" class="cat_cat"><div align="center"><strong>Anuncio</strong></div>

              <div align="center"></div></td>

            <td width="13%" align="center" class="cat_cat">pre&ccedil;o

              <div align="center"></div></td>

            <td width="11%" align="center" class="cat_cat"><strong>&nbsp;&nbsp;&nbsp;A&ccedil;&atilde;o</strong></td>

          </tr>

        </table></td>

        </tr>

	<?php		

		

		if ($_SESSION["txt_user"] == Administrador){

			$sql = "SELECT p.*, c.*, s.* FROM produto p, categoria c, subcategoria s WHERE p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria $complemento ORDER BY p.produto";

		}if ($_SESSION["txt_user"] == Registrado){

			$sql = "SELECT p.*, c.*, s.* FROM produto p, categoria c, subcategoria s WHERE p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria $complemento and anunciante = '$nomecliente' ORDER BY p.produto";

		}

				

			//echo $sql;

			$qry = mysql_query($sql);

			while ($linha = mysql_fetch_array($qry)){	

		?>

      <tr>

        <td width="35%" class="cat"><span class="style4"><?php echo $linha[categoria]?> /&nbsp;<?php echo $linha[subcategoria]?> </span></td>

        <td width="35%" class="cat"><span class="style2"><?php echo $linha[produto] ?></span></td>        

        <td width="7%" align="center" class="cat"><span class="style2"><?php echo $linha[preco] ?></span></td>

        <td width="4%" align="center" class="estilo_L"><a href="principal.php?link=11&amp;acao=Alterar&amp;id=<?php echo $linha[id_produto] ; ?> " > <img src="imagens/alterar.gif" alt="editar" width="25" height="25" border = "0" /> </a></td>

        <td width="5%" align="center" class="estilo_L"><a href ="principal.php?link=11&amp;acao=Excluir&amp;id=<?php echo $linha[id_produto] ; ?>"> <img src="imagens/excluir.gif" alt="excluir" width="16" height="16" border = "0" /></a></td>

      </tr>

      <?php } ?>

      <tr>

        <td colspan="6"><div align="right"> <a href="principal.php?link=11"><img src="imagens/inserir.gif" alt="inserir" width="55" height="16" border = "0"/></a></div></td>

      </tr>

    </table></td>

  </tr>

  <tr>

    <td colspan="2">&nbsp;</td>

  </tr>

  <tr>

    <td width="53%"></td>

    <td width="47%">&nbsp;</td>

  </tr>

  <tr>

    <td>&nbsp;</td>

    <td>&nbsp;</td>

  </tr>

<?php } ?>

</table>

</body>

</html>

