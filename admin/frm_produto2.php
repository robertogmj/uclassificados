<?php include "conexao.php";

$acao 			= $_GET["acao"];
$id 			= $_GET["id"];

if ($acao != "") 
{
	$sql = "select p.*, c.*, s.* from produtos p, lj_categorias c, lj_subcategorias s where p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria and p.id_produto = $id";
	$resultado = mysql_query ($sql);
	$linha = mysql_fetch_array($resultado);
	
	if ($_GET["consulta"] == "sim") {
		$id_categoria 		= $_GET["id_categoria"];}
	else{
	    $id_categoria 	= $linha[id_categoria];}
	
	$id_subcategoria 	= $linha[id_subcategoria];
	$categoria 			= $linha[categoria];
	$subcategoria 		= $linha[subcategoria];		
	$produto 			= $linha[produto];
	$foto 				= $linha[foto];
	$estoque 			= $linha[estoque];
	$preco 				= $linha[preco];	
	$descricao			= $linha[descricao];
	$lancamento			= $linha[lancamento];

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
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	font-size: 24px;
}
-->
</style>

<script language="javascript" type="text/javascript">

function MM_jumpMenu(targ, selObj,restore){
eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
if (restore)
	selObj.selectedIndex=0;
}

</script>

</head>

<body>
<table width="99%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><div align="center" class="style1">Produtos</div></td>
  </tr>
  <tr>
    <td><form id="form1" name="form1" method="post" action="op_produto.php">
      <table width="314" border="1" align="center" cellpadding="2" cellspacing="0">
        <tr>
          <td width="76"><strong>Categoria</strong></td>
          <td width="224">
		  <select name = "txt_goria" onchange="MM_jumpMenu('parent',this,0)">		
		  <?php 
		  		$sql_cat = "select * from lj_categorias order by categoria";
				$result = mysql_query($sql_cat);
				
				while ($registro = mysql_fetch_array($result))
				{?>
										
				<option value = "principal.php?link=11&amp;acao=<?php echo $acao;?>&consulta=sim&id_categoria=<?php echo $registro[id_categoria]; ?>&amp;id=<?php echo $id ?>" <?php if ($registro[id_categoria] == $id_categoria) echo " selected"; ?>><?php echo $registro[categoria] ?> </option>
						  
		  		<?php } ?>  
		  </select>		  </td>
        </tr>
		
		<?php if($id_categoria !="") { ?>
		    <tr>
          <td width="76"><strong>SubCategoria</strong></td>
          <td width="224">
		  <select name = "txt_id_subcategoria">		  
		  <?php 
		  		$sql_subcat = "select * from lj_subcategorias where id_categoria = $id_categoria order by subcategoria";
				$result