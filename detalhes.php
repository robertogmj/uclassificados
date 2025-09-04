<?php include "conexao.php";
$id = $_GET["id"];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link href="estilos.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
.style5 {color: #FF0000; font-size: 12px; font-weight: bold; font-family:Geneva, Arial, Helvetica, sans-serif; }
-->
</style>
</head>

<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>
	  <p>
	    <?php  
		$sql= "SELECT c.*, p.*, DATE_FORMAT(datapro, '%d/%m/%Y') AS datapro FROM categoria c, produto p WHERE c.id_categoria=p.id_categoria and p.id_produto='$id'";		
		$resultado = mysql_query($sql);
		$linha = mysql_fetch_array($resultado);		
		
		$id_produto = $linha[id_produto];
		$categoria 	= $linha[categoria];
		$produto 	= $linha[produto];
		$dataanun	= $linha[datapro];
		$foto		= $linha[foto];
		$foto2		= $linha[foto2];
		$foto3		= $linha[foto3];
		$foto4		= $linha[foto4];
		$foto5		= $linha[foto5];
		$preco		= $linha[preco];
		$estoque	= $linha[estoque];
		$descricao	= $linha[descricao];
		$anunciante	= $linha[anunciante];
		
	
	?>
	  </p>
    <p><b><div class="detalhescats">Categoria: <?php echo "$categoria" ?> </b><img src="imagens/barra.gif" width="100%" height="5" /></p></div>
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td colspan="4"><table width="80%" border="0" align="center" cellpadding="0" cellspacing="0">
          <tr>
            <td><a href="admin/fotos/<?php echo $foto;?>" rel="lightbox[roadtrip]" title="<?php echo $produto; ?>"><?php echo "<img src =admin/fotos/".$foto." border =0 width=200px align=left>"; ?> </a><b>
              <div class="detalhestitles"><?php echo $produto; ?> </b></div><br />              	
                <div class="detalhesdescricao"><b>Pre&ccedil;o: </b><span class="style5">R$ <?php echo $preco; ?></span><br /></div>
                <div class="detalhesdescricao"><b>Anunciante:</b> <span class="detalheslinks"><a href="index.php?link=21&id=<?php echo $anunciante; ?>"><?php echo $anunciante; ?></a></span></div>
                <div class="detalhesdescricao"><b>Data do Anuncio:</b> <span class="detalheslinks"><?php echo $dataanun; ?></a></span></div><br /><br />
                <img src="imagens/barra.gif" width="100%" height="5" />
                <?php if($foto2 != ""){ ?>
                <div id="thumbsdetalhes"><a href="admin/fotos/<?php echo $foto2;?>" rel="lightbox[roadtrip]" title="<?php echo $produto; ?>"><?php echo "<img src =admin/fotos/".$foto2." border =0 width=50px height=50px align=left>"; ?> </a></div>
                <?php } ?>
                <?php if($foto3 != ""){ ?>
                <div id="thumbsdetalhes"><a href="admin/fotos/<?php echo $foto3;?>" rel="lightbox[roadtrip]" title="<?php echo $produto; ?>"><?php echo "<img src =admin/fotos/".$foto3." border =0 width=50px height=50px align=left>"; ?> </a></div>
                <?php } ?>
				<?php if($foto4 != ""){ ?>
                <div id="thumbsdetalhes"><a href="admin/fotos/<?php echo $foto4;?>" rel="lightbox[roadtrip]" title="<?php echo $produto; ?>"><?php echo "<img src =admin/fotos/".$foto4." border =0 width=50px height=50px align=left>"; ?> </a></div>
				<?php } ?>
                <?php if($foto5 != ""){ ?>
                <div id="thumbsdetalhes"><a href="admin/fotos/<?php echo $foto5;?>" rel="lightbox[roadtrip]" title="<?php echo $produto; ?>"><?php echo "<img src =admin/fotos/".$foto5." border =0 width=50px height=50px align=left>"; ?> </a></div> 
                <?php } ?>
				 <form id="form1" name="frmcarrinho" method="post" action="index.php?link=1">
			    <label>
				
			    <div align="center">
			      <input name="txt_produto" type="hidden" id="txt_produto" value = "<?php  echo @mysql_result($sql_geral,$i,produto); ?>" />
                  <input name="txt_preco" type="hidden" id="txt_preco" value = "<?php  echo @mysql_result($sql_geral,$i,preco); ?>" />
                  <input name="txt_qtde" type="hidden" id="txt_qtde" value = "1" />
                  <input type="hidden" name="id_produto" value = "<?php  echo $id_produto; ?>"/>
			      <a href="index.php?link=20&amp;id=<?php echo $id_produto; ?>"><img src="imagens/comprar.gif" border="0"/></a>
			      <input name="funcao" type="hidden" id="funcao" value="INSERIR" />
			    </div>
			    </label>
			    <label></label>
				 </form>				</td>
          </tr>          
        </table></td>
      </tr>      
      <tr>
        <td colspan="4">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="4" class="linha">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="4"><img src="imagens/descricao_produto.jpg" width="540" height="38" /></td>
      </tr>
      <tr>
        <td class="detalhesdescricaoanuncio" colspan="4"><?php echo nl2br($descricao); ?></td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
</html>
