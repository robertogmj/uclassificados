<?php  include "conexao.php";

	$id_cat 	= $_GET["id_cat"];
	$id_subcat 	= $_GET["id_subcat"];
	$pagina		= $_GET["pagina"];
	

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Loja Virtual - Intelimax</title>
<link href="estilos.css" rel="stylesheet" type="text/css" />
</head>

<body>
<table width="100%" border="0" align="left" cellpadding="0" cellspacing="0">
  <tr>
    <td>
	  <p>
	    <?php  $sql_cat= mysql_query("SELECT * FROM categoria WHERE id_categoria = '$id_cat'");
		$resultado = mysql_fetch_array($sql_cat); ?>
        <div class="detalhescats"> <?php echo "<b> $resultado[categoria] <b>"; ?>
	    
	    <?php  if($id_subcat != "") 
	{
		$sql_subcat= mysql_query("SELECT * FROM subcategoria WHERE id_subcategoria = '$id_subcat'");
		$result = mysql_fetch_array($sql_subcat);
		echo " - " .$result[subcategoria];
		}?>  </div>
      
	  <img src="imagens/barra.gif" width="100%" height="5" />
	 
<?php 
  if ($id_subcat != "")
  {
  	$sql="SELECT s.*, p.* FROM subcategoria s, produto p WHERE s.id_subcategoria = p.id_subcategoria and p.id_subcategoria = '$id_subcat' and ativo = 'S'"; 
 }
 else
 { 	$sql="SELECT c.*, p.* FROM categoria c, produto p WHERE c.id_categoria = p.id_categoria and p.id_categoria = '$id_cat' and ativo = 'S' ";
 
 }
 
 $resultado = mysql_query($sql);
 $qtde_registro = mysql_num_rows($resultado);
 $i=0;
 
 //Início da Paginação
 
 if ($pagina=="")
 { $pagina=1;}
 
 $maximo = 4;
 $inicio= $pagina-1;
 
 $inicio=$maximo*$inicio;
 
 $novo_sql = $sql ." ORDER BY p.id_produto DESC LIMIT $inicio, $maximo"; 
 $consulta = mysql_query($novo_sql);
 
 $produtos_por_pagina = mysql_num_rows($consulta);
 
 //fim da paginação
 
?>
	  
	  <div class="detalhescats">Quantidade de Produtos: <?php  echo $qtde_registro?><img src="imagens/barra.gif" width="100%" height="5" /></div>     
	  <table width="100%" border="0" cellspacing="0" cellpadding="4">
        <tr>
		
		<?php  $sql_geral = mysql_query($novo_sql);			
			while ($i < $produtos_por_pagina)
			{
				$id_produto = @mysql_result($sql_geral,$i,id_produto);
			?>	
	          <td width="50%" align ="center" style="border-bottom:1px #CCCCCC dotted; border-right:1px #CCCCCC dotted;"><table width="100%" border="0" cellspacing="3" cellpadding="2">
            <tr>
              <td colspan="2" align="left"><?php  echo "<img src =admin/fotos/".@mysql_result($sql_geral,$i,foto)." border =0 width=200 height=200 align=left>"; ?>  
			  <p class="detalhestitles"><strong><?php  echo @mysql_result($sql_geral,$i,produto); ?></strong></p><br />
			  <div class="detalhesdescricao"><strong>preço: R$ <?php  echo @mysql_result($sql_geral,$i,preco); ?></strong></div><br />
              <div class="detalhesdescricao"><strong>Anunciante: <?php echo @mysql_result($sql_geral,$i,anunciante); ?></strong></div>

			  </td>
            </tr>
            <tr>
              <td align="left"><form id="form1" name="frmcarrinho" method="post" action="index.php?link=6">
                <label>
                <input name="txt_produto" type="hidden" id="txt_produto" value = "<?php  echo @mysql_result($sql_geral,$i,produto); ?>" />
                <input name="txt_preco" type="hidden" id="txt_preco" value = "<?php  echo @mysql_result($sql_geral,$i,preco); ?>" />
                <input name="txt_qtde" type="hidden" id="txt_qtde" value = "1" />
                <input type="hidden" name="id_produto" value = "<?php  echo $id_produto; ?>"/>
                </label>
                <label></label>
                <input name="funcao" type="hidden" id="funcao" value="INSERIR" />
              </form></td>
              <td align="left"><div align="right"><a href="index.php?link=10&amp;id=<?php echo @mysql_result($sql_geral,$i,id_produto) ?>"><img src="imagens/detalhes.gif" border="0" /></a></div></td>
            </tr>
          </table></td>
        
		<?php  
		$i++;
		if ($i%2==0)
		  echo "</tr>";
		   } ?>
      </table>
	<?php  
$menos=$pagina-1; //serve para voltar uma página
$mais =$pagina+1;
$p_ini = $mais-1;
$p_ini = $maximo*$p_ini;

$pg_sql = $sql ." LIMIT $p_ini, $maximo"; 

$consulta_pag = mysql_query($pg_sql);
$p_total=mysql_num_rows($consulta_pag);

$p=1;
$pgs=$qtde_registro/$maximo;
$formatado = number_format($pgs);

if ($formatado< $pgs)
{
	$formatado = $formatado +1;
}

echo "<p align=right>|";

while ($p<=$formatado)
{
	if ($pagina ==$p)
	{
		echo "<b>$p</b> | "; 
	}
	else
	{
		echo " <a href = \"index.php?link=2&id_cat=$id_cat&id_subcat=$id_subcat&pagina=$p\">$p</a><font color = '#3366cc'>|</font> ";
	}
	$p++;
}
echo "</p>";
?>
    </td>
  </tr>
</table>
</body>
</html>
