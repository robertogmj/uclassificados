<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>Untitled Document</title>

<script language="javascript" type="text/javascript">
function critica(){
		if(document.formlogin.txt_login.value==""){
			alert("O campo Login é obrigatório");
			document.formlogin.txt_login.focus();
			return(false);
		}
		
	
		if(document.formlogin.txt_senha.value==""){
			alert("O campo senha é obrigatório");
			document.formlogin.txt_senha.focus();
			return(false);
		}
		
		return(true);
	}

function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}

	function VerificaCPF () {
	if (vercpf(document.form_cliente.txt_cpf.value)) 
	{document.form_cliente.submit();}else 
	{errors="1";if (errors) alert('O CPF é Invalido');
	document.form_cliente.txt_cpf.focus();
	document.retorno = (errors == '');}}
	function vercpf (txt_cpf) 
	{if (txt_cpf.length != 11 || txt_cpf == "00000000000" || txt_cpf == "11111111111" || txt_cpf == "22222222222" || txt_cpf == "33333333333" || txt_cpf == "44444444444" || txt_cpf == "55555555555" || txt_cpf == "66666666666" || txt_cpf == "77777777777" || txt_cpf == "88888888888" || txt_cpf == "99999999999")
	return false;
	add = 0;
	for (i=0; i < 9; i ++)
	add += parseInt(txt_cpf.charAt(i)) * (10 - i);
	rev = 11 - (add % 11);
	if (rev == 10 || rev == 11)
	rev = 0;
	if (rev != parseInt(txt_cpf.charAt(9)))
	return false;
	add = 0;
	for (i = 0; i < 10; i ++)
	add += parseInt(txt_cpf.charAt(i)) * (11 - i);
	rev = 11 - (add % 11);
	if (rev == 10 || rev == 11)
	rev = 0;
	if (rev != parseInt(txt_cpf.charAt(10)))
	return false;
	alert('O CPF INFORMADO É VÁLIDO.');return true;}	
	
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}

function critica_cadastro(){
		
		if(document.form_cliente.tx_email.value==""){
			alert("O campo email é obrigatório");
			document.form_cliente.tx_email.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_login.value==""){
			alert("O campo Login é obrigatório");
			document.formlogin.txt_login.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value==""){
			alert("O campo CPF é obrigatório");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
					
		if(document.form_cliente.tx_nome.value==""){
			alert("O campo nome é obrigatório");
			document.form_cliente.tx_nome.focus();
			return(false);
		}
		
		if(document.form_cliente.tx_endereco.value==""){
			alert("O campo endereço é obrigatório");
			document.form_cliente.tx_endereco.focus();
			return(false);
		}
		
		if(document.form_cliente.tx_bairro.value==""){
			alert("O campo bairro é obrigatório");
			document.form_cliente.tx_bairro.focus();
			return(false);
		}
		
		if(document.form_cliente.tx_cidade.value==""){
			alert("O campo cidade é obrigatório");
			document.form_cliente.tx_cidade.focus();
			return(false);
		}
				
		if(document.form_cliente.tx_cep.value==""){
			alert("O campo CEP é obrigatório");
			document.form_cliente.tx_cep.focus();
			return(false);
		}
		
		if(document.form_cliente.tx_fone.value==""){
			alert("O campo Telefone é obrigatório");
			document.form_cliente.tx_fone.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value=="11111111111"){
			alert("CPF é Invalido");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value=="22222222222"){
			alert("CPF é Invalido");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value=="33333333333"){
			alert("CPF é Invalido");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value=="44444444444"){
			alert("CPF é Invalido");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value=="55555555555"){
			alert("CPF é Invalido");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value=="66666666666"){
			alert("CPF é Invalido");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value=="77777777777"){
			alert("CPF é Invalido");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value=="88888888888"){
			alert("CPF é Invalido");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value=="99999999999"){
			alert("CPF é Invalido");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value=="00000000000"){
			alert("CPF é Invalido");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value=="12345678901"){
			alert("CPF é Invalido");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value=="98765432101"){
			alert("CPF é Invalido");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value=="98765432109"){
			alert("CPF é Invalido");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
		if (!aceitarcontrato.checked == true)
            {
                alert('Assinale a caixa "Li e Aceito", se você aceitar os termos do contrato');
                form_cliente.aceitarcontrato.focus();
                return false;
            }        
    			
		if(document.form_cliente.tx_email.value.indexOf('@') == - 1 || document.form_cliente.tx_email.indexOf('.') == - 1){
			alert("Email inválido");
			document.form_cliente.tx_email.focus();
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
<link href="estilos.css" rel="stylesheet" type="text/css" />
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



            <td class="fundo">
            <form id="formlogin" name="formlogin" action="logar.php" method="post" onsubmit="return critica()">

                <table width="53%" cellpadding="2" cellspacing="2">

                  <tr> </tr>

                  <tr>

                    <td width="18%" align="right">Email:</td>

                    <td width="82%"><input type="text" name="txt_email" id="txt_login" /></td>

                  </tr>

                  <tr>

                    <td align="right">Senha:</td>

                    <td><label>

                      <input type="password" name="txt_senha" id="txt_senha" />

                    </label></td>

                  </tr>

                  <tr>

                    <td>  <input type="hidden" name="pagina" value="<?php  if ($pagina!= "") echo $pagina; else echo $lin; ?>" />

</td>

                    <td><input type="submit" name="button" id="button" value="Entrar" /></td>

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
            	<form id="form_cliente" name="form_cliente" method="post" action="op_cliente.php" onsubmit="return critica_cadastro()">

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

                          <td width="85%" bgcolor="#F9F9F9"><input name="tx_email" type="text" id="tx_email" size="40" /></td>

                        </tr>

                        <tr>

                          <td width="15%" bgcolor="#F9F9F9"><span class="style1">Login:</span></td>

                          <td width="85%" bgcolor="#F9F9F9"><input name="txt_login" type="text" id="txt_login" size="30" maxlength="30" /></td>

                        </tr>
                        
                        <tr>

                       <td width="15%" bgcolor="#F9F9F9"><span class="style1">CPF:</span></td>

                       <td width="85%"><input name="txt_cpf" type="text" id="txt_cpf" size="11" maxlength="11">
</td>

                       <td align="right">&nbsp;</td>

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

                            <td bgcolor="#F9F9F9"><input name="tx_nome" type="text" id="tx_nome" size="40" /></td>

                          </tr>

                          <tr>

                            <td align="right" bgcolor="#F9F9F9"><div align="left" class="style1"><font size="1">ENDERE&Ccedil;O </font></div></td>

                            <td bgcolor="#F9F9F9"><input name="tx_endereco" type="text" id="tx_endereco" size="40" /></td>

                          </tr>

                          <tr>

                            <td align="right" bgcolor="#F9F9F9"><div align="left" class="style1"><font size="1">BAIRRO</font></div></td>

                            <td bgcolor="#F9F9F9"><input name="tx_bairro" type="text" id="tx_bairro" size="40" /></td>

                          </tr>

                          <tr>

                            <td colspan="2" align="right" bgcolor="#F9F9F9"><table width="100%" border="0">

                                <tr>

                                  <td width="18%" align="right" class="style2"><div align="left"><font size="1"><strong>CIDADE</strong></font></div></td>

                                  <td width="37%"><input name="tx_cidade" type="text" id="tx_cidade" size="40" /></td>

                                  <td width="5%"><font size="1"><strong>CEP:</strong></font></td>

                                  <td width="20%"><input name="tx_cep" type="text" id="tx_cep" size="40" /></td>

                                  <td width="4%"><font size="1" ><strong>UF</strong></font></td>

                                  <td width="16%"><select name="tx_uf">

                                      <?php include "estadoslist.php"; ?>

                                  </select></td>

                                </tr>

                            </table></td>

                          </tr>

                          <tr>

                            <td colspan="2" align="right" bgcolor="#F9F9F9"><table width="100%" border="0" bordercolor="#FFFF00">

                                <tr>

                                  <td width="13%" align="right" class="style2"><div align="left"><font size="1"><strong>FONE</strong></font></div></td>

                                  <td width="22%"><input name="tx_fone" type="text" id="tx_fone" size="40" /></td>

                                  <td width="11%" align="right"><font size="1"><strong>SEXO</strong></font></td>

                                  <td width="19%"><select name="tx_sexo">

                                      <option value="M" <? if ($sexo=="M"){echo "selected";} ?> >Masculino</option>

                                      <option value="F" <? if ($sexo=="F"){echo "selected";} ?> > Feminino</option>

                                    </select>

                                  </td>

                                  <td align="right">&nbsp;</td>

                                </tr>                                                          
                                
                            </table></td>

                          </tr>
                          
                          <tr>

                             <td colspan="2"><div id="boxtermodeuso"><?php include "contratouso.php" ?></div></td>

                           </tr>
                           <tr>

                             <td width="250px" colspan="2"> <input name="aceitarcontrato" type="checkbox" value="aceito" />
                             Li e Aceito os Termos do Contrato de Uso</td>
                           </tr>                          
                                
                           </table></td>

                          </tr>

                      </table></td>

                  </tr>

                  <tr>

                    <td height="20" bgcolor="#FFFFFF"><div align="center">
                    
                    <?php
                    $nome = "uclassificados";        
			        // Recebe concatenado o nome da pessoa + o tempo
			        $aux = $nome.time();
        	        // Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
			        $tx_senha = substr(md5($aux),0,8);
					?>

                      <input type="hidden" name="id" value= " <?php  echo $id; ?>" />
                      
                      <input type="hidden" name="tx_senha" value= " <?php  echo $tx_senha; ?>" />
                      
                      <input type="hidden" name="acao" value = "<?php  if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />

                      <input type="hidden" name="pagina" value="<?php  if ($pagina!= "") echo $pagina; else echo $lin ?>" />

                      <input type="submit" name="Submit2" value="<?php  if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" onclick="VerificaCPF();"/>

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

