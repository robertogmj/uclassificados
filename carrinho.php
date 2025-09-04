<?php
include "conexao.php";
session_start();
	$funcao = $_POST["funcao"];
	$id_produto 	= $_POST["id_produto"];
	$produto 		= $_POST["txt_produto"];
	$preco 			= $_POST["txt_preco"];
	$txt_qtde	 	= $_POST["txt_qtde"];
 //Gerar novo pedido


	if($_SESSION["id_pedido"]=="" || $_SESSION["id_pedido"]==0){

		// inserindo o usuário em compra na tabela pedido

        $data = date("Ymd");
		if ($_SESSION[cliente][ID]!="")
		{
			$sql="insert into pedido (id_cliente, data_pedido, id_status) values('".$_SESSION[cliente][ID]."','$data','1')";
		}else
		{
			$sql="insert into pedido (data_pedido, id_status) values('$data','1')";
		}
		//mysql_query($sql) or die ("não foi possível inserir dados");	
		$grava=mysql_query($sql,$db);

		if($grava===false){

			echo mysql_error();

		}

		else{

			// buscar o último registro da sessão do cliente no servidor

			$strSQL="select * from pedido where id_pedido=last_insert_id()";// pegar o valor da chave primária da tabela pedidos só que pegando o valor do último registro da sessão do cliente

			$consultaUltimoRegistro=mysql_query($strSQL,$db);

			if($consultaUltimoRegistro===false){

				header("location:../../index.php?".$url."&txtMSG=Erro ao adicionar o produto no carrinho. (Achar último registro da sessão)");

			}

			elseif(mysql_num_rows($consultaUltimoRegistro)==0){

				header("location:../../index.php?".$url."&txtMSG=Erro ao adicionar o produto no carrinho. (Achar último registro da sessão)");

			}

			else{

				$linhaUltimoRegistro=mysql_fetch_array($consultaUltimoRegistro);

				$_SESSION["id_pedido"] = $linhaUltimoRegistro["id_pedido"];

			}

		}

	}

if ($funcao == "ALTERAR"){
	$v_atualiza = $_POST[codprod];
	
	//Pega a chave do Array
	$chave = array_keys($v_atualiza);
	$totalprodutos =0;
	for($i=0; $i<sizeof($chave); $i++) {
	$indice = $chave[$i];
	$txt_qtde 	= $v_atualiza[$indice][QTDE];
	$id_produto = $v_atualiza[$indice][IDPRODUTO];
	if ($v_atualiza[$indice][QTDE]>0){
		$sql= "UPDATE carrinho SET qtde = '$txt_qtde' WHERE id_produto='$id_produto' and id_pedido='".$_SESSION["id_pedido"]."'";}
	else{
	    $sql="DELETE FROM carrinho WHERE id_produto='$id_produto' and id_pedido='".$_SESSION["id_pedido"]."'";}
	mysql_query($sql) or die ("não foi possível inserir dados");
	
	}
	
	
echo "<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=6'>";
}

// Inserir o produto no carrinho
if ($funcao == "INSERIR"){

 //Verifica se já existe este produto cadastrado
 	$sql_cons = mysql_query("SELECT * FROM carrinho WHERE id_produto='$id_produto' and id_pedido='".$_SESSION["id_pedido"]."'");
	$cont = mysql_num_rows($sql_cons);
	if ($cont > 0 ){ //se já existe ele vai alterar a quantidade apenas
		
		$sql= "UPDATE carrinho SET qtde = qtde +1 WHERE id_produto='$id_produto' and id_pedido='".$_SESSION["id_pedido"]."'";
		//echo $sql; 
		} else {
		
		$sql= "INSERT INTO carrinho (id_pedido, id_produto, valor, qtde) VALUES ('".$_SESSION["id_pedido"]."', '$id_produto', '$preco','$txt_qtde')"; }
   
   mysql_query($sql) or die ("não foi possível inserir dados");
    
   echo "<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=6'>";
   }
   
   $sql_quant = mysql_query("select sum(qtde) as qtde from carrinho where id_pedido='".$_SESSION["id_pedido"]."'");
   $coluna = mysql_fetch_array($sql_quant);
   $totalprodutos = $coluna[qtde];
   






?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<script language="javascript">

	function enviar(opcao){
	
		if (opcao=='A'){
			document.frmcarrinho.opc_atualizar.value=1;
			document.frmcarrinho.submit();
					
		} 
		
		if (opcao =='E') {
			document.frmcarrinho.opc_excluir.value = 1;
			document.frmcarrinho.submit();
		}
	
	}
	</script>
<style type="text/css">
<!--
.style1 {font-size: 9px}
.style4 {font-size: 12px}
.style5 {
	color: #FF0000;
	font-size: 16px;
	font-style: italic;
	font-weight: bold;
}
-->
</style>
</head>

<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>
	 <p><img src="imagens/img_carrinho1.jpg" width="580" height="30" />
      <div align="center"><img src="imagens/barra.gif" width="100%" height="5" />
	  
	
	  
         <?php  
		 	if ($_SESSION["id_pedido"]!="" && $_SESSION["id_pedido"]!=0 ){			
	  			$sql_cons = mysql_query("SELECT * FROM carrinho WHERE id_pedido ='".$_SESSION["id_pedido"]."'");
				$cont = mysql_num_rows($sql_cons);
				if ($cont <= 0 ) 
		 
		 { ?>
		 <br />
		 <br />
		 <br />
         <strong>Não há nenhum produto em seu carrinho de compra</strong>s.
         <?php  } else {  ?>
		 
		<br />
        <br />
      </div>
	  
      <table width="100%">
        <tr>
          <td class="linha"><strong>Siga os seguintes passos para compra</strong><br />
              <br />
No campo &quot;Qtde&quot; escolha a  quantidade de produtos que desejar depois clique em atualizar<br />
Se optar por excluir algum produto marque a caixa ao lado e clique na lixeira </span></td>
        </tr>
      </table>
      <form id="frmcarrinho" name="frmcarrinho" method="post" action="index.php?link=6">
	  <div align="center">

	    <strong>Produtos	do seu carrinho </strong></div>
	  <table width="99%" border="0" cellpadding="0" cellspacing="0" class="fundo">
        <tr>
  <td colspan="2" bgcolor="#EAEAEA" class="texto"><span class="style1"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Qtde</strong></span></td>
          <td width="51%" bgcolor="#EAEAEA" class="texto"><span class="style1"><strong>&nbsp;Produto</strong></span></td>
          <td width="14%" bgcolor="#EAEAEA" class="texto"><span class="style1"><strong>&nbsp;Valor</strong></span></td>
          <td width="19%" bgcolor="#EAEAEA" class="texto"><span class="style1"><strong>&nbsp;Subtotal</strong></span></td>
          </tr>
		<?php  
			$sql = mysql_query("select p.*, c.* from produto p, carrinho c where p.id_produto = c.id_produto and c.id_pedido ='".$_SESSION["id_pedido"]."'");
			  $total= 0;
			  $i=0;
			  while ($coluna = mysql_fetch_array($sql)) { 
			  $i++;
			  	$subtotal 	 = $coluna[preco]* $coluna[qtde] ;
				$total 		 = $total + $subtotal;
				$codprod[$i] = $coluna[id_produto];					

			  ?>		
		 
        <tr>
          
		  <td colspan="2"><input name="codprod[<?php  echo $i; ?>][QTDE]" type="text" value="<?php  echo $coluna[qtde] ?>"  size="3" />
            <span class="style1">
            <input type="hidden" name="codprod[<?php  echo $i; ?>][IDPRODUTO]"   value="<?php  echo $coluna[id_produto]; ?>"/>
            <input type="hidden" name="funcao"   value="ALTERAR"/>
            </span>            <label></label></td>
		  <td><span class="style1"><?php  echo $coluna[produto]; ?></span></td>
          <td><span class="style1">R$ <?php  echo $coluna[preco];; ?></span></td>
          <td><span class="style1">
            
            R$ 
            <?php  echo $subtotal ;?></span></td>
          </tr>
		<?php  } ?>
        <tr>
          <td colspan="5"><label></label>            <label><img src="imagens/barra.gif" width="100%" height="5" /></label></td>
          </tr>
        <tr>
          <td width="12%">&nbsp;</td>
          <td colspan="2"><input name="submit" type="submit" class="input" style="cursor:pointer;" value="ATUALIZAR"/></td>
          <td><span class="style4">Total a pagar </span></td>
          <td class="style5">R$
              <?php  echo $total; ?>          </td>
        </tr>
        <tr>
          <td colspan="5"><img src="imagens/barra.gif" width="100%" height="5" /></td>
          </tr>
      </table>
	  
      </form>	
	  
    <p align="center"><a href="index.php?link=1"><img src="imagens/continuar.gif" width="149" height="25" border="0" /></a></a> <a href="index.php?link=12"><img src="imagens/quero_caixa.jpg" border="0" /></a></p>
    <p align="center">&nbsp;</p></td>
  </tr> <?php }}?>
</table>
</body>
</html>
<?php  

   $sql_quant = mysql_query("select sum(valor * qtde) as valor from carrinho where id_pedido='".$_SESSION["id_pedido"]."'");
   $coluna = mysql_fetch_array($sql_quant);
   
   $_SESSION[ValorTotal]= $coluna[valor];
   
   
    $sql_quant = mysql_query("select sum(qtde) as qtde from carrinho where id_pedido='".$_SESSION["id_pedido"]."'");
    $coluna = mysql_fetch_array($sql_quant);
   
    $_SESSION[TotalProdutos] = $coluna[qtde];
	
	//atualiza o total na tabela de pedidos

	$atualiza_pedido=mysql_query("UPDATE pedido SET total_pedido = '".$_SESSION["ValorTotal"]."' where id_pedido='".$_SESSION["id_pedido"]."'");

  
  ?>