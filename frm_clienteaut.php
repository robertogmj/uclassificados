<?php  include "conexao.php";

session_start();

$pagina	 = $_GET["pagina"];

$acao 	= $_GET["acao"];

$id 	= $_GET["id"];

$pagina	= $_GET["pagina"];

$lin	= $_GET["link"];

?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>Untitled Document</title>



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
			   
			   if (document.form1.txt_cpf.value == "00000000000")			   

			   {

			     alert("CPF Invalido");

				 document.form1.txt_cpf.focus();

				 return(false);

			   

			   }
			   
			   if (document.form1.txt_cpf.value == "11111111111")			   

			   {

			     alert("CPF Invalido");

				 document.form1.txt_cpf.focus();

				 return(false);

			   

			   }
			   
			   if (document.form1.txt_cpf.value == "22222222222")			   

			   {

			     alert("CPF Invalido");

				 document.form1.txt_cpf.focus();

				 return(false);

			   

			   }
			   
			   if (document.form1.txt_cpf.value == "33333333333")			   

			   {

			     alert("CPF Invalido");

				 document.form1.txt_cpf.focus();

				 return(false);

			   

			   }
			   
			   if (document.form1.txt_cpf.value == "44444444444")			   

			   {

			     alert("CPF Invalido");

				 document.form1.txt_cpf.focus();

				 return(false);

			   

			   }
			   
			   if (document.form1.txt_cpf.value == "55555555555")			   

			   {

			     alert("CPF Invalido");

				 document.form1.txt_cpf.focus();

				 return(false);

			   

			   }
			   
			   if (document.form1.txt_cpf.value == "66666666666")			   

			   {

			     alert("CPF Invalido");

				 document.form1.txt_cpf.focus();

				 return(false);

			   

			   }
			   
			   if (document.form1.txt_cpf.value == "77777777777")			   

			   {

			     alert("CPF Invalido");

				 document.form1.txt_cpf.focus();

				 return(false);

			   

			   }
			   
			   if (document.form1.txt_cpf.value == "88888888888")			   

			   {
			     alert("CPF Invalido");

				 document.form1.txt_cpf.focus();

				 return(false);			   

			   }
			   
			   if (document.form1.txt_cpf.value == "99999999999")			   

			   {

			     alert("CPF Invalido");

				 document.form1.txt_cpf.focus();

				 return(false);			   

			   }
			   
			   <?php			   
			   	for ($t = 9; $t < 11; $t++) {
            	for ($d = 0, $c = 0; $c < $t; $c++) {
                $d += $txt_cpf{$c} * (($t + 1) - $c);
            	}

            	$d = ((10 * $d) % 11) % 10;

            	if ($txt_cpf{$c} != $d) {
            	}
        		}
				?>
			   
			   if (document.form1.txt_cpf.value != $d)			   

			   {
			   <?php			   
			   	for ($t = 9; $t < 11; $t++) {
            	for ($d = 0, $c = 0; $c < $t; $c++) {
                $d += $cpf{$c} * (($t + 1) - $c);
            	}

            	$d = ((10 * $d) % 11) % 10;

            	if ($cpf{$c} != $d) {
            	}
        		}
				?>
			     alert("CPF Invalido");

				 document.form1.txt_cpf.focus();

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

</head>

<body>

<table width="42%" border="0" cellspacing="0" cellpadding="0">

  <tr>

    <td><div align="center"><strong>Cadastro</strong></div></td>

  </tr>

  <tr>

    <td><table width="100%">

      <tr>

        <td><img src="imagens/registrar.jpg" width="580" height="30" /></td>

      </tr>

      <tr>

        <td class="linha">Se voc&ecirc; ja realizou o seu cadastro entre com o seu email e senha </td>

      </tr>

      <tr>

        <td><table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">

          <tr>



            <td class="fundo"><form id="frmlogin" name="frmlogin" method="post" action="admin/logar2.php" onsubmit="return critica()">

                <table width="53%" cellpadding="2" cellspacing="2">

                  <tr> </tr>

                  <tr>

                    <td width="18%" align="right">Login:</td>

                    <td width="82%"><input name="txt_login" type="text" id="txt_login" /></td>

                  </tr>

                  <tr>

                    <td align="right">Senha:</td>

                    <td><label>

                      <input name="txt_senha" type="password" id="txt_senha" />

                    </label></td>

                  </tr>

                  <tr>

                    <td>  <input type="hidden" name="pagina" value="<?php  if ($pagina!= "") echo $pagina; else echo $lin; ?>" />

</td>

                    <td><input type="submit" name="Submit" value="Entrar"/></td>

                  </tr>

                </table>

            </form></td>

          </tr>

          <tr>

            <td>&nbsp;</td>

            </tr>

        </table></td>

      </tr>

      <tr>

        <td><img src="imagens/cadastro.jpg" width="580" height="30" /></td>

      </tr>

      <tr>

        <td class="fundo"><table border = "0" align = "center" cellspacing = "1" cellpadding = "0">

          <tr>

            <td width="504" bgcolor = "#660000" class="conteiner_esq"><table width = "100%" border="0" cellspacing = "0" bordercolor = "#3F638F">

                <form action="op_cliente.php" method="post" name="form1" id="form1" onsubmit="return validar()" enctype="multipart/form-data">

                  <tr>

                    <td height="20" align="center" bordercolor="#990000"  bgcolor="990000"><font size="2" color="#FFFFFF"><strong>CADASTRO DE CLIENTE / ANUNCIANTE</strong></font></td>

                  </tr>

                  <tr>

                    <td height="20" bgcolor="#F9F9F9"><table width="100%" border="0" cellspacing="2" cellpadding="0">

                        <tr>

                          <td colspan="2" bgcolor="#F9F9F9"><div align="center"></div></td>

                        </tr>

                        <tr>

                          <td colspan="2" bgcolor="#F9F9F9"><div align="center" class="style3">Digite seus dados para acesso ao site</div></td>

                        </tr>

                        <tr>

                          <td colspan="2" bgcolor="#F9F9F9">&nbsp;</td>

                        </tr>

                        <tr>

                          <td width="15%" bgcolor="#F9F9F9"><span class="style1">Email:</span></td>

                          <td width="85%" bgcolor="#F9F9F9"><input name="txt_email" type="text" id="txt_email" size="68" maxlength="80" /></td>

                        </tr>

                        <tr>

                          <td width="15%" bgcolor="#F9F9F9"><span class="style1">Login:</span></td>

                          <td width="85%" bgcolor="#F9F9F9"><input name="txt_login" type="text" id="txt_login" size="30" maxlength="30" /></td>

                        </tr>

                        <tr>

                          <td bgcolor="#F9F9F9"><span class="style1">Senha:</span></td>

                          <td bgcolor="#F9F9F9"><input name="txt_senha" type="password" id="txt_senha" size="30" maxlength="30" /></td>

                        </tr>

                        <tr>

                          <td bgcolor="#F9F9F9"><span class="style1">Confirma:</span></td>

                          <td bgcolor="#F9F9F9"><input name="txt_confirma" type="password" id="txt_confirma" size="30" maxlength="30" /></td>

                        </tr>

                        <tr>

                          <td bgcolor="#F9F9F9">&nbsp;</td>

                          <td bgcolor="#F9F9F9">&nbsp;</td>

                        </tr>

                      </table>

                        <table width="100%" border="0" cellpadding="0" cellspacing="2" bordercolor="#FF00FF">

                          <tr>

                            <td colspan="2" align="right" bgcolor="#F9F9F9"><div align="center" class="style3">Digite seus dados pessoais </div></td>

                          </tr>

                          <tr>

                            <td colspan="2" align="right" bgcolor="#F9F9F9"><div align="center"></div></td>

                          </tr>

                          <tr>

                            <td width="14%" align="right" bgcolor="#F9F9F9"><div align="left" class="style1"><font size="1"> NOME </font></div></td>

                            <td bgcolor="#F9F9F9"><input name="txt_nome" type="text" id="txt_nome" size="68" maxlength="80" /></td>

                          </tr>

                          <tr>

                            <td align="right" bgcolor="#F9F9F9"><div align="left" class="style1"><font size="1">ENDERE&Ccedil;O </font></div></td>

                            <td bgcolor="#F9F9F9"><input name="txt_endereco" type="text" id="txt_endereco" size="68" maxlength="80" /></td>

                          </tr>

                          <tr>

                            <td align="right" bgcolor="#F9F9F9"><div align="left" class="style1"><font size="1">BAIRRO</font></div></td>

                            <td bgcolor="#F9F9F9"><input name="txt_bairro" type="text" id="txt_bairro" size="68" maxlength="60" /></td>

                          </tr>

                          <tr>

                            <td colspan="2" align="right" bgcolor="#F9F9F9"><table width="100%" border="0">

                                <tr>

                                  <td width="18%" align="right" class="style2"><div align="left"><font size="1"><strong>CIDADE</strong></font></div></td>

                                  <td width="37%"><input name="txt_cidade" type="text" id="txt_cidade" size="30" maxlength="30" /></td>

                                  <td width="5%"><font size="1"><strong>CEP:</strong></font></td>

                                  <td width="20%"><input name="txt_cep" type="text" id="txt_cep" size="15" /></td>

                                  <td width="4%"><font size="1" ><strong>UF</strong></font></td>

                                  <td width="16%"><select name="txt_uf" id="txt_uf">

                                      <option value="DF" <? if ($uf=="DF"){ echo "selected"; } ?> >DF</option>

                                      <option value="SE" <? if ($uf=="SE"){	echo "selected"; } ?> >SE</option>

                                      <option value="AL" <? if ($uf=="AL"){	echo "selected"; } ?> >AL</option>

                                      <option value="RJ" <? if ($uf=="RJ"){	echo "selected"; } ?> >RJ</option>

                                      <option value="ES" <? if ($uf=="ES"){	echo "selected"; } ?> >ES</option>

                                      <option value="RN" <? if ($uf=="RN"){	echo "selected"; } ?> >RN</option>

                                      <option value="PB" <? if ($uf=="PB"){	echo "selected"; } ?> >PB</option>

                                      <option value="SC" <? if ($uf=="SC"){	echo "selected"; } ?> >SC</option>

                                      <option value="PE" <? if ($uf=="PE"){	echo "selected"; } ?> >PE</option>

                                      <option value="AM" <? if ($uf=="AM"){	echo "selected"; } ?> >AM</option>

                                      <option value="PA" <? if ($uf=="PA"){	echo "selected"; } ?> >PA</option>

                                      <option value="MT" <? if ($uf=="MT"){	echo "selected"; } ?> >MT</option>

                                      <option value="MG" <? if ($uf=="MG"){	echo "selected"; } ?> >MG</option>

                                      <option value="BA" <? if ($uf=="BA"){	echo "selected"; } ?> >BA</option>

                                      <option value="MS" <? if ($uf=="MS"){	echo "selected"; } ?> >MS</option>

                                      <option value="GO" <? if ($uf=="GO"){	echo "selected"; } ?> >GO</option>

                                      <option value="MA" <? if ($uf=="MA"){	echo "selected"; } ?> >MA</option>

                                      <option value="RS" <? if ($uf=="RS"){	echo "selected"; } ?> >RS</option>

                                      <option value="TO" <? if ($uf=="TO"){	echo "selected"; } ?> >TO</option>

                                      <option value="PI" <? if ($uf=="PI"){	echo "selected"; } ?> >PI</option>

                                      <option value="SP" <? if ($uf=="SP"){	echo "selected"; } ?> >SP</option>

                                      <option value="RO" <? if ($uf=="RO"){	echo "selected"; } ?> >RO</option>

                                      <option value="RR" <? if ($uf=="RR"){	echo "selected"; } ?> >RR</option>

                                      <option value="PR" <? if ($uf=="PR"){	echo "selected"; } ?> >PR</option>

                                      <option value="AC" <? if ($uf=="AC"){	echo "selected"; } ?> >AC</option>

                                      <option value="CE" <? if ($uf=="CE"){	echo "selected"; } ?> >CE</option>

                                      <option value="AP" <? if ($uf=="AP"){	echo "selected"; } ?> >AP</option>

                                  </select></td>

                                </tr>

                            </table></td>

                          </tr>

                          <tr>

                            <td colspan="2" align="right" bgcolor="#F9F9F9"><table width="100%" border="0" bordercolor="#FFFF00">

                                <tr>

                                  <td width="13%" align="right" class="style2"><div align="left"><font size="1"><strong>FONE</strong></font></div></td>

                                  <td width="22%"><input name="txt_fone" type="text" id="txt_fone" size="15" /></td>

                                  <td width="11%" align="right"><font size="1"><strong>SEXO</strong></font></td>

                                  <td width="19%"><select name="txt_sexo" id="txt_sexo" >

                                      <option value="M" <? if ($sexo=="M"){echo "selected";} ?> >Masculino</option>

                                      <option value="F" <? if ($sexo=="F"){echo "selected";} ?> > Feminino</option>

                                    </select>

                                  </td>

                                  <td align="right">&nbsp;</td>

                                </tr> 
                                <tr>

                                  <td width="13%" align="right" class="style2"><div align="left"><font size="1"><strong>CPF:</strong></font></div></td>

                                  <td width="22%"><input name="txt_cpf" type="text" id="txt_cpf" size="11" maxlength="11">
</td>

                                  <td align="right">&nbsp;</td>

                                </tr>                            
                                
                            </table></td>

                          </tr>

                      </table></td>

                  </tr>

                  <tr>

                    <td height="20" bgcolor="#FFFFFF"><div align="center">

                      <input type="hidden" name="id" value= " <?php  echo $id; ?>" />

                      <input type="hidden" name="acao" value = "<?php  if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />

                      <input type="hidden" name="pagina" value="<?php  if ($pagina!= "") echo $pagina; else echo $lin ?>" />

                      <input type="submit" name="Submit2" value="<?php  if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />

                    </div></td>

                  </tr>

                </form>

            </table></td>

          </tr>

        </table></td>

      </tr>

      <tr>

        <td>&nbsp;</td>

      </tr>

    </table></td>

  </tr>

  <tr>

    <td>&nbsp;</td>

  </tr>

</table>

</body>

</html>

