<?php
include "conexao.php";
include "biblio.fcn";
$opcao 				= $_GET["opcao"];
$codigo				= $_GET["id"];
$id_categoria 		= $_GET["id_categoria"];
$id_subcategoria 	= $_GET["id_subcategoria"];


if ($opcao!= "")
{

	$sql = "select * from material where id_material='$codigo'";
			 
			 
	$resultado = mysql_query($sql) or die("não foi possível executar a consulta");
	
	$linha = mysql_fetch_array($resultado);
	
	if ($_GET["consulta"] == "sim") {
		$id_categoria 		= $_GET["id_categoria"];}
	else{
	    $id_categoria 	= $linha[Id_categoria];}
	
	if ($_GET["consulta"] == "sim") {
		$id_subcategoria 		= $_GET["id_subcategoria"];}
	else{
	    $id_subcategoria 	= $linha[id_subcategoria];}
					

$id_material 		= $linha[id_material];
$id_assunto 		= $linha[id_assunto];
$assunto 			= $linha[assunto];
$titulo		 		= $linha[titulo];
$conteudo	 		= $linha[conteudo];
$resumo				= $linha[resumo];
$conteudo			= $linha[conteudo];
$ativo				= $linha[ativo];
$duracao			= $linha[duracao];
$tipo				= $linha[tipo];
$caminho			= $linha[caminho];
$lancamento			= $linha[lancamento];





}
?>
<html>
<head>
<title>Cadastro de Materiais</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">

function MM_jumpMenu(targ, selObj,restore){
eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
if (restore)
	selObj.selectedIndex=0;
}


function validar(){
erro = 0;
msg = "Erro no preenchimento do formulário:\n\n";

	if (form1.id_assunto.value==''){
		msg += "O Campo Cliente é obrigatório\n";
		erro = 1;
	}
	if (form1.id_curso.value==''){
		msg += "O Campo Assunto é obrigatório\n";
		erro = 1;
	}

	if (form1.titulo.value==''){
		msg += "O Campo titulo é obrigatório\n";
		erro = 1;
	}
	if (form1.resumo.value==''){
		msg += "O Campo resumo é obrigatório\n";
		erro = 1;
	}
	

	if (erro==1){
		alert (msg);
		return false;
	}
}
</script>
</head>
<body > 
<table width="53%" border="0" align="center" cellspacing="1" cellpadding="0">
 <tr> 
 <td width="80%" bgcolor="#660000">
 <table width="100%" border="1" cellpadding="0" cellspacing="1" bordercolor="#FF0000">
        <form name="form1" method="post" action="cadmateriais.php" onSubmit="return validar()">
         
		<tr>
		  <td height="20" align="center" bordercolor="#993300"  bgcolor="#993300"><font size="2" color="#FFFFFF"><strong>CADASTRO DE ASSUNTOS </strong></font></td>
        </tr>
		     
        <tr> <td height="20" bgcolor="#FFFFFF">
		 
		  <table width="100%" border="0" cellpadding="1" cellspacing="0" bordercolor="#FF00FF">
          <tr> <td colspan="4" align="right">&nbsp;</td></tr>
		  <tr>
		    <td align="right"><div align="center"><font size="1" color="#882418"><strong>CATEGORIA</strong></font></div></td>
		    <td align="right"><div align="center"><font size="1" color="#882418"><strong><font color="#882418">SUBCATEGORIA</font> </strong></font></div></td>
		    <td><div align="center"><font size="1" color="#882418"><strong>ASSUNTO</strong></font></div></td>
		  	</tr>
		  <tr>
		    <td align="right"><div align="center">
                 <select name = "txt_categoria" onChange="MM_jumpMenu('parent',this,0)">
				 <option value="">Selecione </option>		
		  <?php
		  		$sql_cat = "select * from categoria order by categoria";
				$result = mysql_query($sql_cat);
				
				while ($registro = mysql_fetch_array($result))
				{?>
										
				<option value = "index.php?link=11&amp;opcao=<?php echo $opcao;?>&consulta=sim&id_categoria=<?php echo $registro[id_categoria]; ?>&amp;id=<?php echo $id ?>" <?php if ($registro[id_categoria] == $id_categoria) echo " selected"; ?>><?php echo $registro[Categoria] ?> </option>
						  
		  		<?php } ?>  
		  </select>	
		  
            </div></td>
		    <td align="right"><div align="center">
		      <select name = "txt_subcategoria" onChange="MM_jumpMenu('parent',this,0)">
			  <option value=""> Subcategorias ..</option>
                <?php
				$sql_subcat = "select * from subcategoria where id_categoria = $id_categoria order by subcategoria";
				$result = mysql_query($sql_subcat);				
		  		
				
				while ($registro = mysql_fetch_array($result))
				{?>
                <option value = "index.php?link=11&amp;opcao=<?php echo $opcao;?>&consulta=sim&id_categoria=<?php echo $registro[id_categoria]; ?>&id_subcategoria=<?php echo $registro[id_subcategoria]; ?>&amp;id=<?php echo $id ?>" <?php if ($registro[id_subcategoria] == $id_subcategoria) echo " selected"; ?>><?php echo $registro[subcategoria] ?> </option>
                <?php } ?>
              </select>
		    </div></td>
		    <td><div align="center">
		      <select name = "txt_id_assunto">
                <option value=""> Selecione o Assunto </option>
                <?php 
		  		$sql_subcat = "select * from assunto where id_subcategoria = $id_subcategoria order by assunto";
				$result = mysql_query($sql_subcat);
				
				while ($registro = mysql_fetch_array($result))
				{
					$valor = $registro["id_assunto"];
					
					if ($id_assunto == $valor)
					   $selecionado = "selected";
					else
						$selecionado = "";
					
					print "<option value = \"$valor\" $selecionado > $registro[assunto] </option>";
				}
		  
		  ?>
              </select>
		    </div></td>
		    </tr>
		 
		  
          
          
		  <tr>
             <td colspan="4" align="right">&nbsp;</td>
		  </tr>
          
		  <tr>
             <td colspan="4" align="right"><table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr>
                 <td width="11%"><font size="1" color="#993333"><strong>TITULO </strong></font></td>
                 <td width="89%"><div align="left">
                   <input name="txt_titulo" type="text" id="txt_titulo" value="<?php echo $titulo?>" size="65" maxlength="200">
                 </div></td>
                 </tr>
				 <tr>
                 <td width="11%"><strong><font color="#993333" size="1">RESUMO</font></strong></td>
                 <td width="89%"><div align="left">
                   <textarea name="txt_resumo" cols="55" rows="3" id="txt_resumo"><?php echo $resumo ?></textarea>
                 </div></td>
                 </tr>
             </table></td>
             </tr>
          
		 <tr>
           <td colspan="4" align="right">
		   <table width="100%" border="0">
           <tr>
             <td width="13%" align="right" valign="top"><font size="1" color="#993333"><strong>CONTEUDO</strong></font></td>
             <td colspan="4" align="right"><div align="left">
               <textarea name="txt_conteudo" cols="50" rows="8" id="txt_conteudo"><?php echo $conteudo; ?></textarea>
             </div></td>
           </tr>
           <tr>
             <td align="right" valign="top"><font size="1" color="#993333"><strong>TIPO </strong></font></td>
             <td colspan="4" ><div align="left">
               <input name="txt_tipo" type="text" id="txt_tipo" value="<?php echo $tipo; ?>">
             </div></td>
           </tr>
           <tr>
             <td align="right" valign="top"><font size="1" color="#993333"><strong>DURA&Ccedil;&Atilde;O </strong></font></td>
             <td colspan="4" ><div align="left">
               <input name="txt_duracao" type="text" id="txt_duracao" value="<?php echo $duracao; ?>">
             </div></td>
           </tr>
		   <tr>
             <td align="right" valign="top"><strong><font color="#993333" size="1">CAMINHO</font></strong></td>
             <td colspan="4" ><div align="left">
               <input name="txt_caminho" type="text" id="txt_caminho" value="<?php echo $caminho; ?>" size="60">
             </div></td>
           </tr>
           <tr>
             <td align="right" valign="top"><font size="1" color="#993333"><strong>ATIVO </strong></font></td>
             <td width="20%" ><div align="left">
               <select name = "txt_ativo">
                 <option value = "N" <?php if ($ativo=="N") echo "selected" ?>> N&atilde;o </option>
                 <option value = "S" <?php if ($ativo=="S") echo "selected" ?>> Sim </option>
               </select>
             </div></td>
             <td width="10%" >&nbsp;</td>
             <td width="40%" ><div align="right"><font size="1" color="#993333"><strong>LAN&Ccedil;AMENTO</strong></font></div></td>
             <td width="17%" ><select name = "txt_lancamento" id="txt_lancamento">
               <option value = "N" <?php if ($lancamento=="N") echo "selected" ?>> N&atilde;o </option>
               <option value = "S" <?php if ($lancamento=="S") echo "selected" ?>> Sim </option>
             </select></td>
           </tr>
           </table>		   </td>
         </tr>      

		 <tr>
           <td colspan="4" align="right"><input name="txt_id_subcategoria" type="hidden" id="txt_id_subcategoria" value="<?php echo $id_subcategoria; ?>">
<input name="txt_id_categoria" type="hidden" id="txt_id_categoria" value="<?php echo $id_categoria; ?>"></td>
           </tr>
 </table>
 </td>
</tr>
     	<tr>  
		<td height="20" bgcolor="#FFFFFF"> 
		<table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr> 
           <td height="30"> 
		   		<div align="center"> 
                 <?php if ($opcao=="Alterar"){ ?>
                  <input name="opcao" type="hidden" id="opcao" value="Alterar">
                  <input name="codigo" type="hidden" id="codigo" value="<?php echo $codigo ?>">
                  <input name="image" type="image" src="imagens/bt_confalt.gif" width="150" height="20" border="0">
                 
				 <?php } elseif ($opcao=="Excluir"){ ?>
                   <a href="cadvenda.php?opcao=Excluir&codigo=<?php echo $codigo ?>"><img src="imagens/bt_confexc.gif" width="150" height="20" border="0"></a> 
                 <?php } elseif ($opcao=="Consultar"){ ?>
                 <a href="formconsulta.php"><img src="imagens/bt_limpar.gif" width="100" height="20" border="0"></a> 
                 <?php } else { ?>
                     <table cellspacing="5">
                      <tr> 
                      <td height="21"><input name="imageField" type="image" src="imagens/bt_incluir.gif" width="100" height="20" border="0"></td>
                      <td><a href="index.php?link=10&opcao=Consultar"></a></td>
                      <td><a href="index.php?link=10&opcao=Alterar"></a></td>
                       <td><a href="index.php?link=10&opcao=Excluir"></a></td>
                      </tr>
                      </table>
                      <?php } ?>

                    </div></td>
                </tr>
              </table></td>
          </tr>
        </form>
      </table> 
    </td>

  </tr>

</table>

</body>

</html>

