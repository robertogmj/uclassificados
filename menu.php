<?php  
//$id_cat = $_GET["id_cat"];
//$id_subcat = $_GET["id_subcat"];

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link href="estilos.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
.news {
	font-size: 10px;
	font-weight: bold;
	color: #666666;
}
-->
</style>
</head>
<body>
<div id="menu_esquerdo">
<table width="100%">	
  <tr>
         <td colspan="2"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td colspan="2" class="menu_titulo">Anuncios</td>
          </tr>
          <?php
		  		$sql = "SELECT * FROM categoria WHERE id_categoria IN (SELECT id_categoria FROM produto)";
				$qry = mysql_query($sql);
				while ( $linha = mysql_fetch_array($qry))
				{  $id_cat = $linha[id_categoria]; ?>
          <tr>
            <td colspan="2" align="left" class="categoria"><img src=imagens/bulletlupa.png width=20 height=20 /> <a href = "index.php?link=2&amp;id_cat=<?php echo $linha[id_categoria]; ?>"><?php echo $linha[categoria]; ?></a>
                <?php 
			
			$id_cat =$linha[id_categoria];
			
				$sql_subcat = mysql_query("SELECT * FROM subcategoria where id_categoria = '$id_cat' and id_subcategoria IN (SELECT id_subcategoria FROM produto)");
				$cont = mysql_num_rows($sql_subcat);
				if ($cont > 0 )	{
					while($coluna_subcat = mysql_fetch_array($sql_subcat))
				{
				   $id_subcategoria =$coluna_subcat[id_subcategoria];
				   $sql_qtdeprod = mysql_query("SELECT p.*, s.* FROM produto p, subcategoria s WHERE p.id_subcategoria=s.id_subcategoria and p.id_subcategoria = '$id_subcategoria' and ativo = 'S'");
				   $qtde_registro = mysql_num_rows($sql_qtdeprod);
				
				
				echo " </td>
          </tr>
          <tr>
            <td width=14% align=right class=subcategoria><img src=imagens/seta.png width=10 height=10 /></td>
            <td width=86% align=left class=subcategoria><a href = \"index.php?link=2&id_cat=$coluna_subcat[id_categoria]&id_subcat=$coluna_subcat[id_subcategoria]\">$coluna_subcat[subcategoria] ($qtde_registro) </a> </td>
          </tr>" ;}  }?>
                <?php } ?></td>
          </tr>          
        </table></td>
      </tr>
      <!--<tr>
               <td class="menu_titulo">Buscar Anuncio</td>
            </tr>
            <tr>
              <td class="lado1"><form action="index.php?link=3" method="post" name="form1" class="style1" id="form1">
                  <div align="center"><span class="style6">Digite uma palavra-chave</span><br />
                      <label>
                      <input name="txt_valor" type="text" id="txt_valor" size="20" />
                      </label>
                    <br />
                      <label>
                      <select name="txt_cat" id="txt_cat">
                        <option value =""> Todas as categorias </option>
                        <?php  
			    $sql =  mysql_query("SELECT * FROM categoria ORDER BY categoria");
				while ($coluna = mysql_fetch_array($sql)) { ?>
                        <option value="<?php  echo $coluna[id_categoria] ?>"<?php  if ($coluna[id_categoria]==$txt_cat) echo "selected"; ?>>
                          <?php  echo $coluna[categoria]; ?>
                        </option>
                        <?php  } ?>
                      </select>
                      <br />
                      <br />
                      <input type="image" name="imageField" src="imagens/PESQUIZAR_2.gif" />
                      </label>
                      <br />
                  </div>
              </form></td>
        </tr>            
            <tr>
              <td class="menu_titulo">Newsletter</td>
            </tr>
            <tr>
              <td></td>
            </tr>
        </table></td>
        </tr>
      <tr>
        <td>&nbsp;</td>
        <td><table width="97%" cellpadding="0" cellspacing="0">
            <tr>              
              <td><label></label></td>
            </tr>
            <tr>
              <td valign="top"><span class="categoria" style="font-weight:normal">Nome:</span></td>
              <td><input name="textfield" type="text" size="15" maxlength="10" /></td>
            </tr>
            <tr>
              <td colspan="2" align="center" valign="top"><label></label></td>
            </tr>
            <tr>
              <td colspan="2" align="center" valign="top"><label>
                <input type="submit" name="Submit" value="ok" />
              </label></td>
            </tr>
            <tr>
              <td colspan="2" align="center" valign="top"><label><span class="style5">
                <input name="radiobutton" type="radio" value="radiobutton" />
              </span></label>
                <span class="news">Cadastrar
                <label>
                <input name="radiobutton" type="radio" value="radiobutton" />
                </label>
Descadastrar</span></td>
            </tr>
  -->  
    </table></td>
  </tr>
  <tr>
        <td><div class="menu_box"><a href="http://www.bradesco.com.br/indexpf.phtml?pag=/html/content/oportunidade/index_berj.shtm" title="Consulte e Imprima o Boleto de Pagamento do Licenciamento 2012"><img src="imagens/licenclogo.jpg" border="0" /></a></div></td>
 </tr>
 <tr>
        <td><div class="menu_box"><a href="http://www.fipe.org.br/web/index.asp?aspx=/web/indices/veiculos/introducao.aspx" title="Consulta Tabela FIPE"><img src="imagens/fipelogo.jpg" border="0" /></a></div></td>
 </tr>
</table>
</div>
</body>
</html>