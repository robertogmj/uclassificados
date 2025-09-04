<?php  include "conexao.php";

?>
<div id="banners_vert">
<div id="banner_laterais" align="center">
<a href="http://www.ururau.com.br/hotsites/ciadocarro" title="Cia do Carro - Confira as ofertas"><img src="admin/banner/ciadocarrojpg.jpg" width=170 height=140 border=0 /></a>
</div>
<!--<div id="banner_laterais2" align="center">
<?php
$sql = mysql_query("SELECT * FROM banner2 WHERE ativo = 'S' ORDER BY RAND() limit 0,1"); ?>
<a href="http://<?php echo @mysql_result($sql,0,site) ?>" title="<?php echo @mysql_result($sql,0,descricao) ?>">
<?php echo "<img src=admin/banner/".@mysql_result($sql,0,nomearquivo)." width=170 height=70 border=0 />" ?>
</div>
<div id="banner_laterais" align="center">
<?php
$sql = mysql_query("SELECT * FROM banner WHERE ativo = 'S' ORDER BY RAND() limit 0,1"); ?>
<a href="http://<?php echo @mysql_result($sql,0,site) ?>" title="<?php echo @mysql_result($sql,0,descricao) ?>">
<?php echo "<img src=admin/banner/".@mysql_result($sql,0,nomearquivo)." width=170 height=140 border=0 />" ?>
</div>-->
</div>   

<table width="630" border="0" cellpadding="0">
  <tr>
    <td colspan="5" class="barra">Produtos em destaque </td>
  </tr>
  <tr>   
  <?php 
		 $sql=mysql_query( "SELECT p.*, c.* from produto p, categoria c WHERE p.id_categoria = c.id_categoria and destaque = 'S' and ativo = 'S' ORDER BY rand() LIMIT 0, 1");
		 
		 ?>
	
	<td width="600" rowspan="2"><a href="index.php?link=10&amp;id=<?php echo @mysql_result($sql,$i,id_produto) ?>" title="<?php echo @mysql_result($sql,$i,produto); ?>"><?php echo "<img src =admin/fotos/".@mysql_result($sql,$i,foto)." border =0 width=150 height=150 align=right>"; ?></a></div>
    <form id="form1" name="frmcarrinho2" method="post" action="index.php?link=6">
        <label>
        <input name="txt_produto" type="hidden" id="txt_produto" value = "<?php  echo @mysql_result($sql,$i,produto); ?>" />
        <input name="txt_preco" type="hidden" id="txt_preco" value = "<?php  echo @mysql_result($sql,$i,preco); ?>" />
        <input name="txt_qtde" type="hidden" id="txt_qtde" value = "1" />
        <input type="hidden" name="id_produto" value = "<?php  echo @mysql_result($sql,$i,id_produto); ?>"/>
        </label>
        <label></label>
        <input name="funcao" type="hidden" id="funcao" value="INSERIR" />
    </form>
    </td>
    <?php 
		 $sql=mysql_query( "SELECT p.*, c.* from produto p, categoria c WHERE p.id_categoria = c.id_categoria and destaque = 'S' and ativo = 'S' ORDER BY rand() LIMIT 0, 1");
		 
		 ?>
	
	<td width="600" rowspan="2"><a href="index.php?link=10&amp;id=<?php echo @mysql_result($sql,$i,id_produto) ?>" title="<?php echo @mysql_result($sql,$i,produto); ?>"><?php echo "<img src =admin/fotos/".@mysql_result($sql,$i,foto)." border =0 width=150 height=150 align=right>"; ?></a></div>
    <form id="form1" name="frmcarrinho2" method="post" action="index.php?link=6">
        <label>
        <input name="txt_produto" type="hidden" id="txt_produto" value = "<?php  echo @mysql_result($sql,$i,produto); ?>" />
        <input name="txt_preco" type="hidden" id="txt_preco" value = "<?php  echo @mysql_result($sql,$i,preco); ?>" />
        <input name="txt_qtde" type="hidden" id="txt_qtde" value = "1" />
        <input type="hidden" name="id_produto" value = "<?php  echo @mysql_result($sql,$i,id_produto); ?>"/>
        </label>
        <label></label>
        <input name="funcao" type="hidden" id="funcao" value="INSERIR" />
    </form>
    </td>
    <?php 
		 $sql=mysql_query( "SELECT p.*, c.* from produto p, categoria c WHERE p.id_categoria = c.id_categoria and destaque = 'S' and ativo = 'S' ORDER BY rand() LIMIT 0, 1");
		 
		 ?>
	
	<td width="600" rowspan="2"><a href="index.php?link=10&amp;id=<?php echo @mysql_result($sql,$i,id_produto) ?>" title="<?php echo @mysql_result($sql,$i,produto); ?>"><?php echo "<img src =admin/fotos/".@mysql_result($sql,$i,foto)." border =0 width=150 height=150 align=right>"; ?></a></div>
    <form id="form1" name="frmcarrinho2" method="post" action="index.php?link=6">
        <label>
        <input name="txt_produto" type="hidden" id="txt_produto" value = "<?php  echo @mysql_result($sql,$i,produto); ?>" />
        <input name="txt_preco" type="hidden" id="txt_preco" value = "<?php  echo @mysql_result($sql,$i,preco); ?>" />
        <input name="txt_qtde" type="hidden" id="txt_qtde" value = "1" />
        <input type="hidden" name="id_produto" value = "<?php  echo @mysql_result($sql,$i,id_produto); ?>"/>
        </label>
        <label></label>
        <input name="funcao" type="hidden" id="funcao" value="INSERIR" />
    </form>
    </td>

  </tr>
  
  <tr>    
  </tr>
  <tr>
    <td colspan="5"><hr size="size""1" color="#CCCCCC"/></td>
  </tr>
  <tr>  </tr>
</table>
<div id="home_anuncios">
<table width="620" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><B><?php $sql=mysql_query( "SELECT p.*, c.* from produto p, categoria c WHERE p.id_categoria = c.id_categoria and destaque = 'S' and ativo = 'S' ORDER BY rand() LIMIT 0, 1");
	 
	 if(mysql_num_rows($sql) >0) { ?>
	 <table width="100%" border="0" cellspacing="0" cellpadding="4">
       <tr>
         <?php while ($i < mysql_num_rows($sql))
			{ $id_produto = @mysql_result($sql,$i,id_produto);
			?>
      
         <?php 
		$i++;
		if ($i%1==0)
		  echo "</tr>";
		   } ?>
       </tr>
    </table>
	<?php }
	$i = 0; ?>
	<b><b>
	<table width="320" border="0" cellspacing="0" cellpadding="4">
      <tr>
        <?php 
		 $sql=mysql_query("SELECT p.*, c.* from produto p, categoria c WHERE p.id_categoria = c.id_categoria and lancamento = 'S' and ativo = 'S' ORDER BY rand() LIMIT 0, 4");
		
		while ($i < 4)
			{ $id_produto = @mysql_result($sql,$i,id_produto);
			?>
        <td width="50%" align ="center"><table width="309" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td colspan="3">&nbsp;</td>
            </tr>
            <tr>
              <td width="130px" rowspan="2" bordercolor="#CCCCCC" class="texto"><p><?php echo "<img src =admin/fotos/".@mysql_result($sql,$i,foto)." border =0 width=130px height=130px align=left>"; ?><br />
              </p>                  </td>
              <td width="69%" colspan="2" bordercolor="#CCCCCC" class="texto"><p><strong><a href="index.php?link=10&amp;id=<?php echo $id_produto; ?>"><?php echo @mysql_result($sql,$i,produto); ?></strong></a><br />
                <div class="detalhesdescricaoanuncio"><strong>Pre&ccedil;o: </strong>R$ <?php echo @mysql_result($sql,$i,preco); ?><br />
				<strong>Anunciante: </strong><?php echo @mysql_result($sql,$i,anunciante); ?></p></div></td>
            </tr>
            <tr>
              <td bordercolor="#CCCCCC"><form id="form1" name="frmcarrinho" method="post" action="index.php?link=6">
                <label>
                <input name="txt_produto" type="hidden" id="txt_produto" value = "<?php  echo @mysql_result($sql,$i,produto); ?>" />
                <input name="txt_preco" type="hidden" id="txt_preco" value = "<?php  echo @mysql_result($sql,$i,preco); ?>" />
                <input name="txt_qtde" type="hidden" id="txt_qtde" value = "1" />
                <input type="hidden" name="id_produto" value = "<?php  echo $id_produto; ?>"/>                
                </label>
                <label></label>
                <input name="funcao" type="hidden" id="funcao" value="INSERIR" />
              </form></td>
              <td bordercolor="#CCCCCC" ><a href="index.php?link=10&amp;id=<?php echo $id_produto; ?>"><img src="imagens/detalhes.gif" border="0" /></a></td>
            </tr>
            <tr>
              <td colspan="3" class="linha">&nbsp;</td>
            </tr>

        </table></td>
        <?php 
		$i++;
		if ($i%2==0)
		  echo "</tr>";
		   } ?>
      </tr>
    </table>
</div>
<div id="banner_rodape"><?php
$sql = mysql_query("SELECT * FROM banner WHERE ativo = 'S' ORDER BY RAND() limit 0,1"); ?>
<a href="http://<?php echo @mysql_result($sql,0,site) ?>" title="<?php echo @mysql_result($sql,0,descricao) ?>">
<?php echo "<img src=admin/banner/".@mysql_result($sql,0,nomearquivo)." width=160 height=140 border=0 />" ?>
</div>
<div id="banner_rodape"><?php
$sql = mysql_query("SELECT * FROM banner WHERE ativo = 'S' ORDER BY RAND() limit 0,1"); ?>
<a href="http://<?php echo @mysql_result($sql,0,site) ?>" title="<?php echo @mysql_result($sql,0,descricao) ?>">
<?php echo "<img src=admin/banner/".@mysql_result($sql,0,nomearquivo)." width=160 height=140 border=0 />" ?>
</div>
<div id="banner_rodape"><?php
$sql = mysql_query("SELECT * FROM banner WHERE ativo = 'S' ORDER BY RAND() limit 0,1"); ?>
<a href="http://<?php echo @mysql_result($sql,0,site) ?>" title="<?php echo @mysql_result($sql,0,descricao) ?>">
<?php echo "<img src=admin/banner/".@mysql_result($sql,0,nomearquivo)." width=160 height=140 border=0 />" ?>
</div>
<div id="banner_rodape"><?php
$sql = mysql_query("SELECT * FROM banner WHERE ativo = 'S' ORDER BY RAND() limit 0,1"); ?>
<a href="http://<?php echo @mysql_result($sql,0,site) ?>" title="<?php echo @mysql_result($sql,0,descricao) ?>">
<?php echo "<img src=admin/banner/".@mysql_result($sql,0,nomearquivo)." width=160 height=140 border=0 />" ?>
</div>
<div id="banner_rodape"><?php
$sql = mysql_query("SELECT * FROM banner WHERE ativo = 'S' ORDER BY RAND() limit 0,1"); ?>
<a href="http://<?php echo @mysql_result($sql,0,site) ?>" title="<?php echo @mysql_result($sql,0,descricao) ?>">
<?php echo "<img src=admin/banner/".@mysql_result($sql,0,nomearquivo)." width=160 height=140 border=0 />" ?>
</div>