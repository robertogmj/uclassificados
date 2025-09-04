<?php

//include "conexao.php";



session_start();

$nomecliente = $_SESSION[cliente][NOME];



$txt_idcategoria  	= $_POST["txt_idcategoria"];

$pesquisa 			= $_POST["pesquisa"];



 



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

    <td><div align="center">

      <table width="100%" border="0" cellspacing="0" cellpadding="0">

        <tr>

          <td class="cat_cat"><form id="form1" name="form1" method="post" action="">

            <table width="100%" border="0" cellspacing="2" cellpadding="0">

              <tr>

                <td width="27%"><div align="right"><strong>Digite o valor</strong> </div></td>

                <td width="20%"><label>

                  <select name="txt_idcategoria" id="txt_idcategoria">

				  <option value=""> Todas as Categorias </option>

				  <?php 

				  	  $sql = "SELECT * FROM  categoria ORDER BY categoria";

					  $qry = mysql_query($sql);

					  while ( $linha = mysql_fetch_array($qry))

					  {  ?>

					  

					  <option value="<?php echo $linha[id_categoria] ?>"> <?php echo $linha[categoria]; ?> </option>

                 <?php } ?> 

				  </select>

                </label></td>

                <td width="35%"><input type="submit" name="Submit" value="Buscar" />

                  <input name="pesquisa" type="hidden" id="pesquisa" value="S" /></td>

                <td width="18%">&nbsp;</td>

              </tr>

            </table>

                    </form>

          </td>

        </tr>

      </table>

	  	<p>

	  	  <?php 

			if ($pesquisa !="")

			{ 

				if ($txt_idcategoria != "")

				{

					$complemento = " AND p.id_categoria = '$txt_idcategoria'"; 

					$sql_categoria = "SELECT * FROM categoria WHERE id_categoria = '$txt_idcategoria'";

				}

				else

				{

					$complemento = "";

					$sql_categoria = "SELECT * FROM categoria WHERE id_categoria IN (SELECT id_categoria FROM produto)"; 

				}			

			

			//$sql_categoria = "SELECT * FROM categoria";

			$qry_categoria = mysql_query($sql_categoria);

			while($linha_categoria = mysql_fetch_array($qry_categoria))

			{

				$id_cat = $linha_categoria[id_categoria];

				?>

	  	</p>

	  	<table width="100%" border="0" cellspacing="0" cellpadding="0">

          <tr>

            <td width="100%" class="cat_cat"><strong>Categoria: <?php echo $linha_categoria[categoria]?></strong></td>

          </tr>

        </table>

	  	</div></td>

  </tr>

  <tr>

    <td><table width="100%" border="0" cellspacing="2" cellpadding="0">

      <tr>

        <td width="8%" class="cat_cat"><strong>C&oacute;digo</strong></td>

        <td width="26%" class="cat_cat"><strong>Subcategoria</strong></td>

        <td width="43%" class="cat_cat"><strong>Anuncio</strong></td>

        <td width="10%" class="cat_cat"><strong>Pre&ccedil;o</strong></td>

        <td colspan="2" class="cat_cat"><div align="center"><strong>A&ccedil;&atilde;o</strong></div></td>

        </tr>

		

	<?php		

		if ($_SESSION["txt_user"] == Administrador){

			$sql = "SELECT p.*, c.*, s.* FROM produto p, categoria c, subcategoria s WHERE p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria and p.id_categoria= '$id_cat' ORDER BY p.produto";

		}if ($_SESSION["txt_user"] == Registrado){

			$sql = "SELECT p.*, c.*, s.* FROM produto p, categoria c, subcategoria s WHERE p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria and p.id_categoria= '$id_cat' and anunciante = '$nomecliente' ORDER BY p.produto";

		}			

			//echo $sql;

			$qry = mysql_query($sql);

			while ($linha = mysql_fetch_array($qry)){	

		?>

      <tr>

        <td align="center" class="meio"><?php echo $linha[id_produto]; ?></td>

        <td class="meio"><?php echo $linha[subcategoria]; ?></td>

        <td class="meio"><?php echo $linha[produto]; ?></td>

        <td align="center" class="meio"><?php echo $linha[preco]; ?></td>

        <td width="4%" class="meio"><a href="principal.php?link=7&amp;acao=Alterar&amp;id=<?php echo $linha[id_produto]; ?>"><img src="imagens/alterar.gif" width="16" height="16" border="0" /></a></td>

        <td width="9%"class="meio"><a href="principal.php?link=7&amp;acao=Excluir&amp;id=<?php echo $linha[id_produto]; ?>"><img src="imagens/excluir.gif" width="16" height="16" border="0" /></a></td>

      </tr>

	  <?php } ?>

      <tr>

        <td colspan="4">&nbsp;</td>

        <td colspan="2"><div align="right"><a href="principal.php?link=7"><img src="imagens/inserir.gif" width="55" height="16" border="0" /></a></div></td>

        </tr>

    </table>

	<?php } ?>

	</td>

  </tr>

  <tr>

    <td>&nbsp;</td>

  </tr>

  <?php } ?>

</table>

</body>

</html>

