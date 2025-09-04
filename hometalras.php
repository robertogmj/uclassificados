<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<style type="text/css">
<!--
.style2 {
	font-size: 36px;
	font-weight: bold;
}
-->
</style>
</head>

<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>	 
	 <?php  $sql=mysql_query( "SELECT p.*, c.* FROM produtos p, lj_categorias c WHERE p.id_categoria= c.id_categoria  and estoque > 0 and p.lancamento = 1 order by rand() LIMIT 0, 1 ");
	 
	 if(mysql_num_rows($sql) >0) { ?>
	 <table width="100%" border="0" cellspacing="0" cellpadding="0">
       <tr>
         <?php  while ($i < mysql_num_rows($sql))
			{ $id_produto = @mysql_result($sql,$i,id_produto);
			?>
         <td width="50%" height="26" align ="center"><table width="100%" border="0" cellspacing="0" cellpadding="0">
             <tr>
               <td><p><img src="imagens/PROP_1.jpg" width="560" height="155" /></p></td>
             </tr>
             
         </table></td>
         <?php  
		$i++;
		if ($i%2==0)
		  echo "</tr>";
		   } ?>
       </tr>
    </table>
	<?php  }
	$i = 0; ?>
	<img src="imagens/CURSOS.jpg" width="562" height="45" />
	<table width="100%" border="0" cellspacing="0" cellpadding="4">
      <tr>
        <?php  
		 $sql=mysql_query( "SELECT p.*, c.* FROM produtos p, lj_categorias c WHERE p.id_categoria= c.id_categoria  and estoque > 0 and p.lancamento =0 order by rand() LIMIT 0, 0 ");
		
		while ($i < 4)
			{ $id_produto = @mysql_result($sql,$i,id_produto);
			?>
        <td width="50%" align ="center"><table width="100%" border="1" cellspacing="0" cellpadding="2">
            <tr>
              <td><?php  echo @mysql_result($sql,$i,produto); ?></td>
            </tr>
            <tr>
              <td><p><?php  echo "<img src =/fotos/".@mysql_result($sql,$i,foto)." border =0 width=75 align=left>"; ?><br />
                pre&ccedil;o: R$ <?php  echo @mysql_result($sql,$i,preco); ?><br />
                Estoque: <?php  echo @mysql_result($sql,$i,estoque); ?> unidades </p>
                  <form id="form1" name="frmcarrinho" method="post" action="index.php?link=6">
			    <label>
				
			    <input type="hidden" name="txt_produto[<?php  echo $id_produto ; ?>][PRODUTO]" value = "<?php  echo @mysql_result($sql,$i,produto); ?>" />
				
                <input type="hidden" name="txt_produto[<?php  echo $id_produto; ?>][PRECO]" value = "<?php  echo @mysql_result($sql,$i,preco); ?>" />
                <input type="hidden" name="txt_produto[<?php  echo $id_produto; ?>][QTDE]" value = "1" />
                <input type="hidden" name="id_produto" value = "<?php  echo $id_produto; ?>"/>                
                <input type="image" name="imageField" src="imagens/comprar_2.gif" />
			    </label>
			    <label><a href="index.php?link=10&id=<?php  echo $id_produto; ?>"><img src="imagens/detalhes.gif" width="84" height="26" border="0" /></a></label>
			      </form></td>
            </tr>
        </table></td>
        <?php 
		$i++;
		if ($i%2==0)
		  echo "</tr>";
		   } ?>
      </tr>
    </table></td>
  </tr>
</table>
</body>
</html>
