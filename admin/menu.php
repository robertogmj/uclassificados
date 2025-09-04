<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link href="estilo.css" rel="stylesheet" type="text/css" />
</head>

<body>
<table width="182" height="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>          
         <td valign="top"><img src="imagens/paineladmin.png" width="178" height="31" /></td>
         </tr>
          <tr>
            <td valign="top" class="meio"><a href="principal.php?link=27"><img src="../imagens/seta.gif" border="0" /> Alterar dados pessoais </a></td>
          </tr> 
          <tr>
            <td valign="top" class="meio"></td>
          </tr> 
    <td width="178"><table width="178" border="0" cellspacing="0" cellpadding="0">
    <?php if ($_SESSION["txt_user"] == Administrador){ ?>
      <tr>
        <td><img src="imagens/cadastro.png" width="178" height="31" /></td>
      </tr>
      <?php } ?>
      <tr>
        <td><table width="100%" height="100" border="0" cellpadding="2" cellspacing="2">
        <?php if ($_SESSION["txt_user"] == Administrador){ ?>       
          <tr>
            <td width="95%" valign="top" class="meio">
			
			<a href="principal.php?link=2" ><img src="../imagens/seta.gif" border="0" /> Categorias  </a></td>
          </tr>      
          <tr>
            <td valign="top" class="meio"><img src="../imagens/seta.gif" border="0" /> <a href="principal.php?link=4" >SubCategoria</a></td>
          </tr>
         <?php } ?>	
         <?php if ($_SESSION["txt_user"] == Administrador){ ?>
      <tr>
        <td><img src="imagens/pacotes.png" width="178" height="31" /></td>
      </tr>
      <?php } ?>
      <tr>
        <td>
        <?php if ($_SESSION["txt_user"] == Administrador){ ?>       
          <tr>
            <td valign="top" class="meio">
			
			<a href="principal.php?link=29" ><img src="../imagens/seta.gif" border="0" /> Pacotes  </a></td>
          </tr>                
         <?php } ?>
         <?php if ($_SESSION["txt_user"] == Administrador){ ?>
      <tr>
        <td><img src="imagens/clientes.png" width="178" height="31" /></td>
      </tr>
      <?php } ?>
      <tr>
        <td>
        <?php if ($_SESSION["txt_user"] == Administrador){ ?>       
          <tr>
            <td valign="top" class="meio">
			
			<a href="principal.php?link=31" ><img src="../imagens/seta.gif" border="0" /> Clientes Cadastrados  </a></td>
          </tr>                
         <?php } ?>			  	  
          <tr>
            <td><img src="imagens/produto.png" width="178" height="31" /></div></td>
          </tr>
          <tr>
            <td valign="top" class="meio"><a href="principal.php?link=6" ><img src="../imagens/seta.gif" border="0" /> Listagem Geral</a></td>
          </tr>
          <tr>
            <td valign="top" class="meio"><a href="principal.php?link=33" ><img src="../imagens/seta.gif" border="0" /> Listagem por Data</a></td>
          </tr>
          <tr>
            <td valign="top" class="meio"><a href="principal.php?link=8"><img src="../imagens/seta.gif" border="0" /> Busca de Anuncios </a></td>
          </tr>
          <tr>
            <td valign="top" class="meio"><a href="principal.php?link=9"><img src="../imagens/seta.gif" border="0" /> Anuncios por categoria</a> </td>
          </tr>
          <?php if ($_SESSION["txt_user"] == Administrador){ ?>
          <tr>
            <td valign="top" class="meio"><a href="principal.php?link=34" ><img src="../imagens/seta.gif" border="0" /> Anuncios Desativados</a></td>
          </tr>
          <tr>
            <td valign="top" class="meio"><a href="principal.php?link=10&amp;destaque=S"><img src="../imagens/seta.gif" border="0" /> Anuncios em destaque</a> </td>
          </tr>
          <?php } ?>
          <?php if ($_SESSION[cliente][TIPO] != 'Free'){ ?> 
          <tr>
            <td><img src="imagens/conttop.png" width="178" height="31" /></div></td>
          </tr>          
          <tr>
            <td valign="top" class="meio"><a href="principal.php?link=28" ><img src="../imagens/seta.gif" border="0" /> Estatisticas</a></td>
          </tr>
          <?php } ?>
          <?php if ($_SESSION["txt_user"] == Administrador){ ?>                                                                      
          <tr>            
            <td valign="top"><img src="imagens/Banner.png" width="178" height="31" /></td>
          </tr>
          <tr>
            <td valign="top" class="meio"><a href="principal.php?link=24"><img src="../imagens/seta.gif" border="0" /> Banner de Destaque </a></td>
          </tr>
          <?php } ?>           
        </table></td>
      </tr>
    </table></td>
    <td width="10">&nbsp;</td>
  </tr>
</table>

</body>
</html>
