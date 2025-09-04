<?php

session_start();

include "conexao.php";

$acao 	= $_GET["acao"];
$id		= $_GET["id"];
$id_categoria = $_GET[id_categoria];

if ($acao != "")
{
	$sql 	= "SELECT p.*, c.*, s.* FROM produto p, categoria c, subcategoria s WHERE p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria and p.id_produto = '$id'  ";
	
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
	if ($_GET["consulta"] == "sim")
	{
		$id_categoria = $_GET[id_categoria];
	}
	else
	{
		$id_categoria = $linha[id_categoria];
	}
	
	$id_subcategoria = $linha[id_subcategoria];
	$categoria		 = $linha[categoria];
	$subcategoria	 = $linha[subcategoria];
	$produto		 = $linha[produto];
	$preco			 = $linha[preco];
	$descricao		 = $linha[descricao];
	$lancamento		 = $linha[lancamento];
	$detaque		 = $linha[destaque];
	$foto			 = $linha[foto];
	$foto2			 = $linha[foto2];
	$foto3			 = $linha[foto3];
	$foto4			 = $linha[foto4];
	$foto5			 = $linha[foto5];
	$ativo			 = $linha[ativo];
	$anunautor		 = $linha[anunciante];


} 

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<script type="text/javascript" src="jscripts/tiny_mce/tiny_mce.js"></script>
<script type="text/javascript">
<!--
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
//-->
</script>
<script type="text/javascript">
var max=250;
var ancho=300;
function progreso_tecla(obj) {
var progreso = document.getElementById("progreso");
if (obj.value.length < max) {
progreso.style.backgroundColor = "#FFFFFF";
progreso.style.backgroundImage = "url(textarea.png)";
progreso.style.color = "#000000";
var pos = ancho-parseInt((ancho*parseInt(obj.value.length))/250);
progreso.style.backgroundPosition = "-"+pos+"px 0px";
} else {
progreso.style.backgroundColor = "#CC0000";
progreso.style.backgroundImage = "url()";
progreso.style.color = "#FFFFFF";
}
progreso.innerHTML = "("+obj.value.length+" / "+max+")";
}
</script>


<style type="text/css">
<!--
.style2 {font-size: 20px}
-->
</style>
</head>

<body>
<?php

	$txt_nome = $_SESSION[cliente][NOME];
	
	$sql=mysql_query( "SELECT * FROM produto WHERE '$txt_nome' = anunciante" );
	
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
	
	$sql4= "SELECT * FROM cliente WHERE nome = '$anunautor'";  
	$resultado4 = mysql_query($sql4);
	$clinha4 = mysql_fetch_array($resultado4);
		
	$autorpacote		= $clinha4[clipct];
	
	if(mysql_num_rows($sql) > $cllimite) { 

	echo "<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=principal.php?link=6'>
			<script type \"text/JavaScript\">
				alert(\"Desculpe mas o seu numero limite máximo de anuncios foi expirado, você deverá excluir um anuncio antigo para 		criar um novo.\");
			</script>";
	}
?>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><div align="center"></div></td>
  </tr>
  <tr>
    <td><form action="op_produto.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
      <table width="54%" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
          <td class="meio"><table width="403" border="0" align="center" cellpadding="2" cellspacing="0">
            <tr>
              <td colspan="3" align="center" bgcolor="#CCCCCC"><span class="style2">Cadastro de Produto </span></td>
            </tr>
            <tr>
              <td width="83" bgcolor="#F5F5F5"><strong>Categoria</strong></td>
              <td width="157" bgcolor="#F5F5F5"><select name= "txtidcategoria" id="txtidcategoria" onchange="MM_jumpMenu('parent',this,0)">
                  <option></option>
                  <?php
				$sql = "SELECT * FROM categoria ORDER BY categoria";				
				$qry = mysql_query($sql);
				while ($linha = mysql_fetch_array($qry))
				{?>
                  <option value ="principal.php?link=7&amp;acao=<?php echo $acao; ?>&amp;consulta=sim&amp;id_categoria=<?php echo $linha[id_categoria]; ?>&amp;id=<?php echo $id; ?>"<?php if ($linha[id_categoria] == $id_categoria) echo "selected"; ?>><?php echo $linha[categoria]; ?> </option>
                  <?php } ?>
              </select></td>
              <td width="157" bgcolor="#F5F5F5">Autor: <?php echo $anunautor; ?><br />Pacote: <?php echo $autorpacote; ?></td>
            </tr>
            <?php if ($id_categoria !="") {?>
            <tr>
              <td bgcolor="#F5F5F5"><strong>SubCategoria</strong></td>
              <td colspan="2" bgcolor="#F5F5F5"><label>
                <select name="txt_idsubcategoria" id="txt_idsubcategoria">
                  <option value="1"> Selecione a categoria </option>
                  <?php 
			    $sql_subcat = "SELECT * FROM subcategoria WHERE id_categoria =  '$id_categoria' ORDER BY subcategoria";				
				$qry_subcat = mysql_query($sql_subcat);
				while ($linha_subcat = mysql_fetch_array($qry_subcat)){
				
				$valor = $linha_subcat[id_subcategoria];
				
				if ($id_subcategoria == $valor)
				{
					$selecionado = "selected";
				}
				else
				{
					$selecionado ="";
				}
				
				print "<option value = \"$valor\" $selecionado > $linha_subcat[subcategoria] </option>";
								
				}
			
			
			?>
                </select>
              </label></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>Produto</strong></td>
              <td colspan="2" bgcolor="#F5F5F5"><label>
                <input name="txt_produto" type="text" id="txt_produto" value="<?php echo $produto; ?>" size="50" />
              </label></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>Foto</strong></td>              
              <td bgcolor="#F5F5F5"><input name="nome_arquivo" type="file" id="nome_arquivo"  /></td>
              <?php if($foto != ""){ ?>
                <td bgcolor="#F5F5F5"><div id="thumbsdetalhes"><a href="fotos/<?php echo $foto;?>" rel="lightbox[roadtrip]" ><?php echo "<img src =fotos/".$foto." border =0 width=50px height=50px align=left>"; ?> </a></div></td>
                <?php }else{ ?>
			<td bgcolor="#F5F5F5"></td>
		  <?php } ?>
            </tr>
            <?php if ($_SESSION[cliente][TIPO] != 'Free'){ ?>           
            <tr>
              <td bgcolor="#F5F5F5"><strong>Foto 2</strong></td>              
              <td bgcolor="#F5F5F5"><input name="nome_arquivo2" type="file" id="nome_arquivo2" /></td>
              <?php if($foto2 != ""){ ?>
                <td bgcolor="#F5F5F5"><div id="thumbsdetalhes"><a href="fotos/<?php echo $foto2;?>" rel="lightbox[roadtrip]" ><?php echo "<img src =fotos/".$foto2." border =0 width=50px height=50px align=left>"; ?> </a></div></td>
              <?php }else{ ?>
			<td bgcolor="#F5F5F5"></td>
		  <?php } ?>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>Foto 3</strong></td>              
              <td bgcolor="#F5F5F5"><input name="nome_arquivo3" type="file" id="nome_arquivo3" /></td>
			<?php if($foto3 != ""){ ?>
                <td bgcolor="#F5F5F5"><div id="thumbsdetalhes"><a href="fotos/<?php echo $foto3;?>" rel="lightbox[roadtrip]" ><?php echo "<img src =fotos/".$foto3." border =0 width=50px height=50px align=left>"; ?> </a></div></td>
              <?php }else{ ?>
			<td bgcolor="#F5F5F5"></td>
		  <?php } ?>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>Foto 4</strong></td>              
              <td bgcolor="#F5F5F5"><input name="nome_arquivo4" type="file" id="nome_arquivo4" /></td>
			<?php if($foto4 != ""){ ?>
                <td bgcolor="#F5F5F5"><div id="thumbsdetalhes"><a href="fotos/<?php echo $foto4;?>" rel="lightbox[roadtrip]" ><?php echo "<img src =fotos/".$foto4." border =0 width=50px height=50px align=left>"; ?> </a></div></td>
              <?php }else{ ?>
			<td bgcolor="#F5F5F5"></td>
		  <?php } ?>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>Foto 5</strong></td>              
              <td bgcolor="#F5F5F5"><input name="nome_arquivo5" type="file" id="nome_arquivo5" /></td>
			<?php if($foto5 != ""){ ?>
                <td bgcolor="#F5F5F5"><div id="thumbsdetalhes"><a href="fotos/<?php echo $foto5;?>" rel="lightbox[roadtrip]" ><?php echo "<img src =fotos/".$foto5." border =0 width=50px height=50px align=left>"; ?> </a></div></td>
              <?php }else{ ?>
			<td bgcolor="#F5F5F5"></td>
		  <?php } ?>
            </tr>
            <?php } ?>
            <tr>
              <td bgcolor="#F5F5F5"><strong>pre&ccedil;o</strong></td>
              <td colspan="2" bgcolor="#F5F5F5"><label>
                <input name="txt_preco" type="text" id="txt_preco" value="<?php echo $preco; ?>" />
              </label></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>Descri&ccedil;&atilde;o</strong></td>
              <td colspan="2" bgcolor="#F5F5F5"><label>
                <textarea name="txt_descricao" cols="35" rows="6" id="txt_descricao" onkeyup="progreso_tecla(this)"><?php echo $descricao; ?></textarea>
              </label>
              <div id="progreso">(0 / 250)</div>
              </td>
            </tr>
            <?php if ($_SESSION["txt_user"] == Administrador){ ?>
            <tr>
              <td bgcolor="#F5F5F5"><strong>Anuncio Ativo</strong></td>
              <td colspan="2" bgcolor="#F5F5F5"><label>
                <select name="txt_ativo" id="txt_ativo">
                  <option value="S" <?php if($ativo =="S") echo "selected"?>>Sim</option>
                  <option value="N" <?php if($ativo =="N") echo "selected"?>>N&atilde;o</option>
                </select>
              </label></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>Pagina Inicial</strong></td>
              <td colspan="2" bgcolor="#F5F5F5"><label>
                <select name="txt_lancamento" id="txt_lancamento">
                  <option value="S" <?php if($lancamento =="S") echo "selected"?>>Sim</option>
                  <option value="N" <?php if($lancamento =="N") echo "selected"?>>N&atilde;o</option>
                </select>
              </label></td>
            </tr>
            <tr>
              <td bgcolor="#F5F5F5"><strong>Destaque</strong></td>
              <td colspan="2" bgcolor="#F5F5F5"><label>
                <select name="txt_destaque" id="txt_destaque">
                  <option value="S" <?php if($destaque =="S") echo "selected"?>>Sim</option>
                  <option value="N" <?php if($destaque =="N") echo "selected"?>>N&atilde;o</option>
                </select>
              </label></td>
            </tr>            
            <?php } ?>
            <tr>
              <td bgcolor="#F5F5F5">&nbsp;</td>
              <td colspan="2" bgcolor="#F5F5F5">&nbsp;</td>
            </tr>
            <tr>
              <td colspan="3" bgcolor="#F5F5F5"><div align="center">
                  <input type="submit" name="Submit" value="<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
                  <input name="acao" type="hidden" id="acao" value="<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
                  <input name="id" type="hidden" id="id" value="<?php echo $id; ?>" />
                  <input name="txt_idcategoria" type="hidden" id="txt_idcategoria" value="<?php echo $id_categoria; ?>" />
                  <input name="txt_anunciante" type="hidden" id="txt_anunciante" value="<?php echo $_SESSION[cliente][NOME]; ?>" />
 
                  <input name="txt_foto" type="hidden" id="txt_foto" value="<?php echo $foto; ?>" />
                  <input name="txt_foto2" type="hidden" id="txt_foto2" value="<?php echo $foto2; ?>" />
                  <input name="txt_foto3" type="hidden" id="txt_foto3" value="<?php echo $foto3; ?>" />
                  <input name="txt_foto4" type="hidden" id="txt_foto4" value="<?php echo $foto4; ?>" />
                  <input name="txt_foto5" type="hidden" id="txt_foto5" value="<?php echo $foto5; ?>" />
                  
                  
              </div></td>
            </tr>
            <?php } ?>
          </table></td>
        </tr>
      </table>
    </form>
    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>
