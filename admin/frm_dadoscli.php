<script language="JavaScript" type="text/javascript">		 

			 

function validar(){

			   if (document.form1.txt_email.value == "")			   

			   {

			     alert("O campo email é obrigatório");

				 document.form1.txt_email.focus();

				 return(false);

			   

			   }

			   	if (document.form1.txt_email.value.indexOf ('@') == -1 || document.form1.txt_email.value.indexOf ('.') == -1){

				alert("email inválido");

				document.frmlogin.txt_email.focus();

				return(false);

			  }

			   

			   if (document.form1.txt_senha.value == "")

			   {

			     alert("O campo senha é obrigatorio");

				 document.form1.txt_senha.focus();

				 return(false);

			   

			   }

			   

			    if (document.form1.txt_confirma.value == "")

			   {

			     alert("O campo confirma é obrigatorio");

				 document.form1.txt_confirma.focus();

				 return(false);

			   

			   }

			   if (document.form1.txt_senha.value != document.form1.txt_confirma.value)

			   {

			     alert("O campo confirma é diferente do campos senha");

				 document.form1.txt_confirma.focus();

				 return(false);

			   

			   }

			    if (document.form1.txt_nome.value == "")

			   {

			     alert("O campo nome é obrigatorio");

				 document.form1.txt_nome.focus();

				 return(false);

			   

			   }

			   

			    if (document.form1.txt_nome.value == "")

			   {

			     alert("O campo nome é obrigatorio");

				 document.form1.txt_nome.focus();

				 return(false);

			   

			   }

			   

			    if (document.form1.txt_endereco.value == "")

			   {

			     alert("O campo endereço é obrigatorio");

				 document.form1.txt_endereco.focus();

				 return(false);

			   

			   }

			   

			    if (document.form1.txt_bairro.value == "")

			   {

			     alert("O campo bairro é obrigatorio");

				 document.form1.txt_bairro.focus();

				 return(false);

			   

			   }

			   

			    if (document.form1.txt_cidade.value == "")

			   {

			     alert("O campo cidade é obrigatorio");

				 document.form1.txt_cidade.focus();

				 return(false);

			   

			   }

			   

			    if (document.form1.txt_cep.value == "")

			   {

			     alert("O campo cep é obrigatorio");

				 document.form1.txt_cep.focus();

				 return(false);

			   

			   }

			   

			    if (document.form1.txt_uf.value == "")

			   {

			     alert("O campo UF é obrigatorio");

				 document.form1.txt_uf.focus();

				 return(false);

			   

			   }

			   

			   

			   return(true);			 

			 

			 }

			 

			 

          

		    function critica()

			 {

			   if (document.frmlogin.tx_email.value == "")

			   {

			     alert("O campo email é obrigatório");

				 document.frmlogin.tx_email.focus();

				 return(false);

			   

			   }

			   	if (document.frmlogin.tx_email.value.indexOf ('@') == -1 || document.frmlogin.tx_email.value.indexOf ('.') == -1){

				alert("email inválido");

				document.frmlogin.tx_email.focus();

				return(false);

			  }

			   

			   if (document.frmlogin.tx_senha.value == "")

			   {

			     alert("O campo senha é obrigatorio");

				 document.frmlogin.tx_senha.focus();

				 return(false);

			   

			   }

			   

			   return(true);			 

			 

			 }

			 

		

</script>



<style type="text/css">

<!--

.style1 {	color: #385981;

	font-weight: bold;

}

.style2 {color: #385981}

.style3 {	color: #385981;

	font-size: 12px;

	font-weight: bold;

}

-->

</style>


<?php

session_start();

include "conexao.php";

	$sql= "SELECT * FROM cliente WHERE nome = '".$_SESSION[cliente][NOME]."'";		
		$resultado = mysql_query($sql);
		$clinha = mysql_fetch_array($resultado);
		
		$clinome		= $clinha[nome];
		$cliid 			= $clinha[id_cliente];
		$clilogo		= $clinha[logo];
		$clisenha		= $clinha[senha];
		$cliemail	 	= $clinha[email];
		$cliendereco 	= $clinha[endereco];
		$clibairro 		= $clinha[bairro];
		$clicidade	 	= $clinha[cidade];
		$clicep		 	= $clinha[CEP];
		$cliuf 			= $clinha[uf];
		$clifone 		= $clinha[fone];
		$clisexo	 	= $clinha[sexo];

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


<style type="text/css">
<!--
.style2 {font-size: 20px}
-->
</style>
</head>

<body>
<table width = "100%" border="0" cellspacing = "0" bordercolor = "#3F638F">

                <form action="up_dadoscli.php" method="post" name="form1" id="form1" enctype="multipart/form-data" onSubmit="return validar()">

                  <tr>

                    <td height="20" align="center" class="cat_cat"><font size="2" color="#FFFFFF"><strong>CADASTRO DE CLIENTE / ANUNCIANTE</strong></font></td>

                  </tr>

                  <tr>

                    <td height="20" bgcolor="#F9F9F9"><table width="100%" border="0" cellspacing="2" cellpadding="0">

                        <tr>

                          <td colspan="2" bgcolor="#F9F9F9"><div align="center"></div></td>

                        </tr>

                        <tr>

                          <td colspan="2" bgcolor="#F9F9F9"><div align="center" class="style3">Alterar sua senha</div></td>

                        </tr>

                        <tr>

                          <td bgcolor="#F9F9F9"><span class="style1">Nova Senha:</span></td>

                          <td bgcolor="#F9F9F9"><input name="txt_senha" type="password" id="txt_senha" value="<?php echo $clisenha; ?>" size="30" maxlength="30" /></td>

                        </tr>

                        <tr>

                          <td bgcolor="#F9F9F9"><span class="style1">Confirma Nova Senha:</span></td>

                          <td bgcolor="#F9F9F9"><input name="txt_confirma" type="password" id="txt_confirma" value="<?php echo $clisenha; ?>" size="30" maxlength="30" /></td>

                        </tr>

                        <tr>

                          <td bgcolor="#F9F9F9">&nbsp;</td>

                          <td bgcolor="#F9F9F9">&nbsp;</td>

                        </tr>

                      </table>

                        <table width="100%" border="0" cellpadding="0" cellspacing="2" bordercolor="#FF00FF">

                          <tr>

                            <td colspan="2" align="right" bgcolor="#F9F9F9"><div align="center" class="style3">Alterar Dados Pessoais</div></td>

                          </tr>

                          <tr>

                            <td colspan="2" align="right" bgcolor="#F9F9F9"><div align="center"></div></td>

                          </tr>
                          <?php if ($_SESSION[cliente][TIPO] != 'Free'){ ?>
                          <tr>

                                  <td width="13%" align="right" class="style2"><div align="left"><font size="1"><strong>LOGOMARCA</strong></font></div></td>

                                  <td width="22%"><input name="logo_parceiro" type="file" id="logo_parceiro" /></td>

                                  <td align="right">&nbsp;</td>

                         </tr>   
							<?php } ?>
                          <tr>

                            <td align="right" bgcolor="#F9F9F9"><div align="left" class="style1"><font size="1">ENDERE&Ccedil;O </font></div></td>

                            <td bgcolor="#F9F9F9"><input name="txt_endereco" type="text" id="txt_endereco" size="68" maxlength="80" value="<?php echo $cliendereco; ?>"/></td>

                          </tr>

                          <tr>

                            <td align="right" bgcolor="#F9F9F9"><div align="left" class="style1"><font size="1">BAIRRO</font></div></td>

                            <td bgcolor="#F9F9F9"><input name="txt_bairro" type="text" id="txt_bairro" size="68" maxlength="60" value="<?php echo $clibairro; ?>"/></td>

                          </tr>

                          <tr>

                            <td colspan="2" align="right" bgcolor="#F9F9F9"><table width="100%" border="0">

                                <tr>

                                  <td width="18%" align="right" class="style2"><div align="left"><font size="1"><strong>CIDADE</strong></font></div></td>

                                  <td width="37%"><input name="txt_cidade" type="text" id="txt_cidade" size="30" maxlength="30" value="<?php echo $clicidade; ?>" /></td>

                                  <td width="5%"><font size="1"><strong>CEP:</strong></font></td>

                                  <td width="20%"><input name="txt_cep" type="text" id="txt_cep" size="15" value="<?php echo $clicep; ?>" /></td>

                                  <td width="4%"><font size="1" ><strong>UF</strong></font></td>

                                  <td width="16%"><select name="txt_uf" id="txt_uf">

                                      <option value="DF" <? if ($cliuf=="DF"){ echo "selected"; } ?> >DF</option>

                                      <option value="SE" <? if ($cliuf=="SE"){	echo "selected"; } ?> >SE</option>

                                      <option value="AL" <? if ($cliuf=="AL"){	echo "selected"; } ?> >AL</option>

                                      <option value="RJ" <? if ($cliuf=="RJ"){	echo "selected"; } ?> >RJ</option>

                                      <option value="ES" <? if ($cliuf=="ES"){	echo "selected"; } ?> >ES</option>

                                      <option value="RN" <? if ($cliuf=="RN"){	echo "selected"; } ?> >RN</option>

                                      <option value="PB" <? if ($cliuf=="PB"){	echo "selected"; } ?> >PB</option>

                                      <option value="SC" <? if ($cliuf=="SC"){	echo "selected"; } ?> >SC</option>

                                      <option value="PE" <? if ($cliuf=="PE"){	echo "selected"; } ?> >PE</option>

                                      <option value="AM" <? if ($cliuf=="AM"){	echo "selected"; } ?> >AM</option>

                                      <option value="PA" <? if ($cliuf=="PA"){	echo "selected"; } ?> >PA</option>

                                      <option value="MT" <? if ($cliuf=="MT"){	echo "selected"; } ?> >MT</option>

                                      <option value="MG" <? if ($cliuf=="MG"){	echo "selected"; } ?> >MG</option>

                                      <option value="BA" <? if ($cliuf=="BA"){	echo "selected"; } ?> >BA</option>

                                      <option value="MS" <? if ($cliuf=="MS"){	echo "selected"; } ?> >MS</option>

                                      <option value="GO" <? if ($cliuf=="GO"){	echo "selected"; } ?> >GO</option>

                                      <option value="MA" <? if ($cliuf=="MA"){	echo "selected"; } ?> >MA</option>

                                      <option value="RS" <? if ($cliuf=="RS"){	echo "selected"; } ?> >RS</option>

                                      <option value="TO" <? if ($cliuf=="TO"){	echo "selected"; } ?> >TO</option>

                                      <option value="PI" <? if ($cliuf=="PI"){	echo "selected"; } ?> >PI</option>

                                      <option value="SP" <? if ($cliuf=="SP"){	echo "selected"; } ?> >SP</option>

                                      <option value="RO" <? if ($cliuf=="RO"){	echo "selected"; } ?> >RO</option>

                                      <option value="RR" <? if ($cliuf=="RR"){	echo "selected"; } ?> >RR</option>

                                      <option value="PR" <? if ($cliuf=="PR"){	echo "selected"; } ?> >PR</option>

                                      <option value="AC" <? if ($cliuf=="AC"){	echo "selected"; } ?> >AC</option>

                                      <option value="CE" <? if ($cliuf=="CE"){	echo "selected"; } ?> >CE</option>

                                      <option value="AP" <? if ($cliuf=="AP"){	echo "selected"; } ?> >AP</option>

                                  </select></td>

                                </tr>

                            </table></td>

                          </tr>

                          <tr>

                            <td colspan="2" align="right" bgcolor="#F9F9F9"><table width="100%" border="0" bordercolor="#FFFF00">

                                <tr>

                                  <td width="13%" align="right" class="style2"><div align="left"><font size="1"><strong>FONE</strong></font></div></td>

                                  <td width="22%"><input name="txt_fone" type="text" id="txt_fone" size="15" value="<?php echo $clifone; ?>" /></td>

                                  <td width="11%" align="right"><font size="1"><strong>SEXO</strong></font></td>

                                  <td width="19%"><select name="txt_sexo" id="txt_sexo" >

                                      <option value="M" <? if ($clisexo=="M"){echo "selected";} ?> >Masculino</option>

                                      <option value="F" <? if ($clisexo=="F"){echo "selected";} ?> > Feminino</option>

                                    </select>

                                  </td>

                                  <td align="right">&nbsp;</td>

                                </tr>                            
                                
                            </table></td>

                          </tr>

                      </table></td>

                  </tr>

                  <tr>

                    <td height="20" bgcolor="#FFFFFF"><div align="center">

                      <input type="hidden" name="id" value= "<?php echo $id;?>" />
                      
                      <input type="hidden" name="txt_nome" value= "<?php echo $clinome;?>" />
                      
                      <input name="txt_logo" type="hidden" id="txt_logo" value="<?php echo $clilogo; ?>" />

                      <input type="hidden" name="acao" value = "<?php  if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />

                      <input type="hidden" name="pagina" value="<?php  if ($pagina!= "") echo $pagina; else echo $lin ?>" />

                      <input type="submit" name="Submit2" value="<?php  if ($acao !="") {echo $acao;} else { echo "Alterar";} ?>" />

                    </div></td>

                  </tr>

                </form>

            </table>
</body>
</html>
