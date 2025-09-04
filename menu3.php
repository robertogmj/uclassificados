<?php  
$id_cat = $_GET["id_cat"];
$id_subcat = $_GET["id_subcat"];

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
	font-size: 9px;
}
.style5 {font-size: 12px}
-->
</style>
<link href="estilos.css" rel="stylesheet" type="text/css" />
</head>

<body>
<table width="200" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="8">&nbsp;</td>
    <td>&nbsp;</td>
    <td width="8">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><table width="178" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td><img src="imagens/CATEGORIAS.jpg" width="184" height="26" /></td>
      </tr>
      <tr>
        <td class="lado1"><table width="100%" cellpadding="0" cellspacing="0">
          <tr>
            <td colspan="2" class="categoria">Categoria1</td>
          </tr>
          <tr>
            <td width="14%" class="subcategoria"><img src="imagens/seta.jpg" width="20" height="20" /></td>
            <td width="86%" class="subcategoria">Subcategoria 1</td>
          </tr>
          <tr>
            <td class="subcategoria"><img src="imagens/seta.jpg" width="20" height="20" /></td>
            <td class="subcategoria">Subcategoria 2 </td>
          </tr>
          <tr>
            <td class="subcategoria"><img src="imagens/seta.jpg" width="20" height="20" /></td>
            <td class="subcategoria">Subcategoria 3 </td>
          </tr>
          <tr>
            <td colspan="2" class="categoria">Categoria2</td>
          </tr>
          <tr>
            <td class="subcategoria"><img src="imagens/seta.jpg" width="20" height="20" /></td>
            <td class="subcategoria">Subcategoria 1 </td>
          </tr>
          <tr>
            <td class="subcategoria"><img src="imagens/seta.jpg" width="20" height="20" /></td>
            <td class="subcategoria">Subcategoria 2 </td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
      </tr>
    </table></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><table width="178" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td><img src="imagens/PESQUIZAR.jpg" width="184" height="26" /></td>
      </tr>
      <tr>
        <td class="lado1"><form action="index.php?link=3" method="POST" name="form1" class="style1" id="form1">
          <div align="center">Digite uma palavra-chave<br />
            <label>
            <input name="txt_valor" type="text" id="txt_valor" />
            </label><br />
            <label>
            <select name="txt_cat" id="txt_cat">
			<option value =""> Todas as categorias </option>
			<?php  
			    $sql =  mysql_query("SELECT * FROM lj_categorias ORDER BY categoria");
				while ($coluna = mysql_fetch_array($sql)) { ?>
				<option value="<?php  echo $coluna[id_categoria] ?>"<?php  if ($coluna[id_categoria]==$txt_cat) echo "selected"; ?>><?php  echo $coluna[categoria]; ?> </option>
			<?php  } ?>
            </select>
            <br />
            <br />
            <input type="image" name="imageField" src="imagens/PESQUIZAR_2.gif" />
            </label>
          </div>
        </form>        </td>
      </tr>
      <tr>
        <td>&nbsp;</td>
      </tr>
    </table></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td><img src="imagens/newsletter.jpg" width="184" height="24" /></td>
      </tr>
      <tr>
        <td></td>
      </tr>
    </table></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td rowspan="3" valign="top" class="base1"><table width="100%" cellpadding="0" cellspacing="0">
      <tr>
        <td width="17%" valign="top"><span class="style5">&nbsp;Nome</span>:</td>
        <td width="83%"><label>
          <input name="textfield" type="text" size="18" maxlength="50" />
        </label></td>
      </tr>
      <tr>
        <td colspan="2" align="center" valign="top"><label>
          <input type="submit" name="Submit" value="ok" />
        </label></td>
        </tr>
      <tr>
        <td colspan="2" align="center" valign="top"><label>
          <span class="style5">
          <input name="radiobutton" type="radio" value="radiobutton" />
          </span></label>
          <span class="style5">
        Cadastrar 
        <label>
        <input name="radiobutton" type="radio" value="radiobutton" />
        </label>
        Descadastrar</span></td>
        </tr>
    </table></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
