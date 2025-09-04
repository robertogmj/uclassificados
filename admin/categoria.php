<?php include "conexao.php" ;


if ( $Inserir == "ok" ) {

	mysql_query("INSERT INTO lj_categorias (categoria) VALUES ('$txt_categoria')");
}

if ($Alterar =="ok" ) {
	mysql_query ("UPDATE lj_categorias SET categoria='$txt_categoria' WHERE id_categoria = $id");
}

if ($Excluir == "ok") {

   mysql_query("DELETE FROM lj_categorias WHERE id_categoria = $id");
  
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<style type="text/css">
<!--
.style1 {
	font-family: "Times New Roman", Times, serif;
	font-weight: bold;
	font-size: 12px;
}
-->
</style>
</head>
<body>
<table width="750" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td colspan="2"><?php include "cabecalho.php"; ?> </td>
  </tr>
  <tr>
    <td width="172" valign="top"><?php include "menu.php"; ?></td>
    <td width="578"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td><div align="center" class="style1">
          <p>categoria</p>
		  
		  <?php if ($acao != "") {
		  
		  $sql = mysql_query (" SELECT * from lj_categorias Where id_categoria = $id"); ?>
          
		  <form id="form1" name="form1" method="post" action="<?php echo $PHP_SELF ?>">
            <table width="300" border="1" align="center" cellpadding="2" cellspacing="0">
              <tr>
                <td width="93">Categoria</td>
                <td width="207"><label>
                  <input name="txt_categoria" type="text" id="txt_categoria" size="35" value= "<?php echo @mysql_result($sql,0,categoria);  ?>" />
                </label></td>
              </tr>
              <tr>
                <td colspan="2"><label>
                  <div align="center">
                    <input type="hidden" name="id" value= " <?php echo $id; ?>" />
                    <input type="hidden" name="<?php echo $acao ?>" value = "ok" />
                    <input type="submit" name="Submit" value="OK" />
                    </div>
                </label></td>
                </tr>
            </table>
              </form>
			  <?php } else { ?>
          <table width="99%" border="1" cellspacing="0" cellpadding="0">
            <tr>
              <td width="91%">Categorias </td>
              <td colspan="2"><div align="center">A&ccedil;&atilde;o</div></td>
              </tr>
			  <?php $sql = mysql_query("select * from lj_categorias");
			  while ($coluna = mysql_fetch_array($sql)) { ?>
			   
            <tr>
              <td><?php echo $coluna[categoria] ?> </td>
              <td width="4%"><a href="?acao=Alterar&id= <?php echo $coluna[id_categoria] ; ?> " > <img src="imagens/alterar.gif" width="16" height="16" border = "0" /> </a></td>
              <td width="5%"><a href ="?Excluir=ok&id=<?php echo $coluna[id_categoria] ; ?>"> <img src="imagens/excluir.gif" width="16" height="16" border = "0" /></a></td>
            </tr>
			<?php } ?>
            <tr>
              <td colspan="3"><div align="right"><a href = "?acao=Inserir"> <img src="imagens/inserir.gif" width="55" height="16" border = "0"/></div></a></td>
              </tr>
          </table>
		  <?php } ?>
          <p>&nbsp;</p>
        </div></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td colspan="2"><?php include "rodape.php"; ?> </td>
  </tr>
</table>

</body>
</html>
