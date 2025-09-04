<?php include "conexao.php";
$id = $_GET["id"];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<link href="estilos.css" rel="stylesheet" type="text/css" />
</head>

<body>
<?php  
		$sql= "SELECT *	FROM cliente WHERE nome='$id'";		
		$resultado = mysql_query($sql);
		$anunciante = mysql_fetch_array($resultado);
			
		$anuid 			= $anunciante[id_cliente];
		$anunome		= $anunciante[nome];
		$anulogo		= $anunciante[logo];		
		$anuemail	 	= $anunciante[email];
		$anuendereco 	= $anunciante[endereco];
		$anubairro 		= $anunciante[bairro];
		$anucep			= $anunciante[CEP];
		$anucidade	 	= $anunciante[cidade];
		$anuuf 			= $anunciante[uf];
		$anufone 		= $anunciante[fone];			
?>

<table width="95%" border="0" cellspacing="0" cellpadding="0" align="center">
  <tr>
  <td class="detalhescats" colspan="2"><strong>Perfil do Anunciante</strong></td>
  </tr>
  <tr>
    <td width="37%" rowspan="9"><div align="center">
    <?php if($anulogo!=""){ ?>
    <img src="admin/logos/<?php echo $anulogo; ?>" width="250" height="250" /></div></td>
    <?php } else { ?>
    <img src="imagens/semlogo.jpg" width="250" height="250" /></div></td>
    <?php } ?>
    <td class="detalhesdescricaoanuncio" width="63%"><strong>Empresa: </strong><?php echo $anunome; ?>    
    </td>
  </tr>
  <tr>
    <td class="detalhesdescricaoanuncio"><strong>Email:</strong> <?php echo $anuemail; ?></td>
  </tr>
  <tr>
    <td class="detalhesdescricaoanuncio"><strong>Endereço:</strong> <?php echo $anuendereco; ?></td>
  </tr>
  <tr>
    <td class="detalhesdescricaoanuncio"><strong>Bairro:</strong> <?php echo $anubairro; ?></td>
  </tr>
  <tr>
    <td class="detalhesdescricaoanuncio"><strong>CEP:</strong> <?php echo $anucep; ?></td>
  </tr>
  <tr>
    <td class="detalhesdescricaoanuncio"><strong>Cidade:</strong> <?php echo $anucidade; ?></td>
  </tr>
  <tr>
    <td class="detalhesdescricaoanuncio"><strong>UF:</strong> <?php echo $anuuf; ?></td>
  </tr>
  <tr>
    <td class="detalhesdescricaoanuncio"><strong>Telefone:</strong> <?php echo $anufone; ?></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="detalhesdescricaoanuncio" colspan="2"><strong>Anuncios <?php echo $anunome; ?></strong></td>
  </tr>
  <tr>
    <td colspan="2"></td>
  </tr>
  <tr>
    <td colspan="2">
    
    <table width="100%" border="0" cellspacing="0" cellpadding="4">
    <tr> 
      <?php 
		  $sql=mysql_query( "SELECT p.*, c.* from produto p, categoria c WHERE p.id_categoria = c.id_categoria and ativo = 'S' and anunciante = '$anunome' ORDER BY rand() LIMIT 0, 1");
		 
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
		  $sql=mysql_query( "SELECT p.*, c.* from produto p, categoria c WHERE p.id_categoria = c.id_categoria and ativo = 'S' and anunciante = '$anunome' ORDER BY rand() LIMIT 0, 1");
		 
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
		  $sql=mysql_query( "SELECT p.*, c.* from produto p, categoria c WHERE p.id_categoria = c.id_categoria and ativo = 'S' and anunciante = '$anunome' ORDER BY rand() LIMIT 0, 1");
		 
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
		 $sql=mysql_query( "SELECT p.*, c.* from produto p, categoria c WHERE p.id_categoria = c.id_categoria and ativo = 'S' and anunciante = '$anunome' ORDER BY rand() LIMIT 0, 1");
		 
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
		  $sql=mysql_query( "SELECT p.*, c.* from produto p, categoria c WHERE p.id_categoria = c.id_categoria and ativo = 'S' and anunciante = '$anunome' ORDER BY rand() LIMIT 0, 1");
		 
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
              <td colspan="3" class="linha">&nbsp;</td>
            </tr>

        </table></td>
        </tr>
    </table>
    
    </td>
  </tr>
</table>
</body>
</html>
