<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>Untitled Document</title>

<script language="javascript" type="text/javascript">
function critica(){
		if(document.formlogin.txt_login.value==""){
			alert("O campo Login e obrigatorio");
			document.formlogin.txt_login.focus();
			return(false);
		}
		
	
		if(document.formlogin.txt_senha.value==""){
			alert("O campo senha e obrigatorio");
			document.formlogin.txt_senha.focus();
			return(false);
		}
		
		return(true);
	}


function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}

function critica_cadastro(){
		
		if(document.form_cliente.tx_email.value==""){
			alert("O campo email e obrigatorio");
			document.form_cliente.tx_email.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_login.value==""){
			alert("O campo Login e obrigatorio");
			document.formlogin.txt_login.focus();
			return(false);
		}
		
		if(document.form_cliente.txt_cpf.value==""){
			alert("O campo CPF e obrigatorio");
			document.form_cliente.txt_cpf.focus();
			return(false);
		}
		
					
		if(document.form_cliente.tx_nome.value==""){
			alert("O campo nome e obrigatorio");
			document.form_cliente.tx_nome.focus();
			return(false);
		}
		
		if(document.form_cliente.tx_endereco.value==""){
			alert("O campo endereço e obrigatorio");
			document.form_cliente.tx_endereco.focus();
			return(false);
		}
		
		if(document.form_cliente.tx_bairro.value==""){
			alert("O campo bairro e obrigatorio");
			document.form_cliente.tx_bairro.focus();
			return(false);
		}
		
		if(document.form_cliente.tx_cidade.value==""){
			alert("O campo cidade e obrigatorio");
			document.form_cliente.tx_cidade.focus();
			return(false);
		}
				
		if(document.form_cliente.tx_cep.value==""){
			alert("O campo CEP e obrigatorio");
			document.form_cliente.tx_cep.focus();
			return(false);
		}
		
		if(document.form_cliente.tx_fone.value==""){
			alert("O campo Telefone e obrigatorio");
			document.form_cliente.tx_fone.focus();
			return(false);
		}
						    			
		if(document.form_cliente.tx_email.value.indexOf('@') == - 1 || document.form_cliente.tx_email.indexOf('.') == - 1){
			alert("Email inválido");
			document.form_cliente.tx_email.focus();
			return(false);
		}
									
		return(true);
	}
	
	
	function Apenas_Numeros(caracter)
{
  var nTecla = 0;
  if (document.all) {
          nTecla = caracter.keyCode;
  } else {
          nTecla = caracter.which;
  }
  if ((nTecla> 47 && nTecla <58)
  || nTecla == 8 || nTecla == 127
  || nTecla == 0 || nTecla == 9  // 0 == Tab
  || nTecla == 13) { // 13 == Enter
          return true;
  } else {
          return false;
  }
}
function validaCPF(txt_cpf) 
 {
   erro = new String;
 
        if (txt_cpf.value.length == 11)
        {       
                        txt_cpf.value = txt_cpf.value.replace('.', '');
                        txt_cpf.value = txt_cpf.value.replace('.', '');
                        txt_cpf.value = txt_cpf.value.replace('-', '');
 
                        var nonNumbers = /\D/;
        
                        if (nonNumbers.test(txt_cpf.value)) 
                        {
                                        erro = "A verificacao de CPF suporta apenas números!"; 
                        }
                        else
                        {
                                        if (txt_cpf.value == "00000000000" || 
                                                        txt_cpf.value == "11111111111" || 
                                                        txt_cpf.value == "22222222222" || 
                                                        txt_cpf.value == "33333333333" || 
                                                        txt_cpf.value == "44444444444" || 
                                                        txt_cpf.value == "55555555555" || 
                                                        txt_cpf.value == "66666666666" || 
                                                        txt_cpf.value == "77777777777" || 
                                                        txt_cpf.value == "88888888888" || 
                                                        txt_cpf.value == "99999999999") {
                                                        
                                                        erro = "Número de CPF inválido!"
                                        }
        
                                        var a = [];
                                        var b = new Number;
                                        var c = 11;
 
                                        for (i=0; i<11; i++){
                                                        a[i] = txt_cpf.value.charAt(i);
                                                        if (i < 9) b += (a[i] * --c);
                                        }
        
                                        if ((x = b % 11) < 2) { a[9] = 0 } else { a[9] = 11-x }
                                        b = 0;
                                        c = 11;
        
                                        for (y=0; y<10; y++) b += (a[y] * c--); 
        
                                        if ((x = b % 11) < 2) { a[10] = 0; } else { a[10] = 11-x; }
        
                                        if ((txt_cpf.value.charAt(9) != a[9]) || (txt_cpf.value.charAt(10) != a[10])) {
                                                erro = "Número de CPF inválido.";
                                                
                                        }
                        }
        }
        else
        {
                if(txt_cpf.value.length == 0)
                        return false
                else
                        erro = "Número de CPF inválido.";
        }
        if (erro.length > 0) {
                        alert(erro);
                        document.form_cliente.txt_cpf.focus();
                        return false;
        }       
        return true;    
 }
 
 //envento onkeyup
 function maskCPF(txt_cpf) {
        var evt = window.event;
        kcode=evt.keyCode;
        if (kcode == 8) return;
        if (txt_cpf.value.length == 3) { txt_cpf.value = CPF.value + '.'; }
        if (txt_cpf.value.length == 7) { txt_cpf.value = CPF.value + '.'; }
        if (txt_cpf.value.length == 11) { txt_cpf.value = CPF.value + '-'; }
 }
 
 // evento onBlur
 function formataCPF(txt_cpf)
 {
        with (txt_cpf)
        {
                value = value.substr(0, 3) + '.' + 
                                value.substr(3, 3) + '.' + 
                                value.substr(6, 3) + '-' +
                                value.substr(9, 2);
        }
 }
 function retiraFormatacao(txt_cpf)
 {
        with (txt_cpf)
        {
                value = value.replace (".","");
                value = value.replace (".","");
                value = value.replace ("-","");
                value = value.replace ("/","");
        }
 }
//-->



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

.mudarsenha {
	color:#006699;

	font-size: 12px;

	font-weight: bold;
	
	text-decoration:none;

}

-->

</style>
<link href="estilos.css" rel="stylesheet" type="text/css" />
</head>

<body>

<table width="42%" border="0" cellspacing="0" cellpadding="0">

  <tr>

    <td><table width="100%">

      <tr>

        <td><img src="imagens/registrar.jpg" width="580" height="30" /></td>

      </tr>

      <tr>

        <td class="linha">Se você; ja realizou o seu cadastro entre com o seu login e senha </td>

      </tr>

      <tr>

        <td><table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">

          <tr>



            <td class="fundo">
            <form id="formlogin" name="formlogin" action="logar.php" method="post" onsubmit="return critica()">

                <table width="53%" cellpadding="2" cellspacing="2">

                  <tr> </tr>

                  <tr>

                    <td width="18%" align="right">Login::</td>

                    <td width="82%"><input type="text" name="txt_login" id="txt_login" /></td>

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

                    <td><input type="submit" name="button" id="button" value="Entrar" /> - <a href="index.php?link=23" class="mudarsenha">Esqueci a senha</a></td>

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

            <td colspan="2" bgcolor = "#660000" class="conteiner_esq"><table width = "100%" border="0" cellspacing = "0" bordercolor = "#3F638F">
            	<form id="form_cliente" name="form_cliente" method="post" action="op_cliente.php" onsubmit="return validaCPF(txt_cpf)" >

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

                       <td width="85%"><input name="txt_cpf" type="text" id="txt_cpf" class="imput" size="12" maxlength="11" onKeyPress="return Apenas_Numeros(event);" onBlur="validaCPF(this);"></td>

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

                                    </select>                                  </td>

                                  <td align="right">&nbsp;</td>
                                </tr>                                                          
                                
                            </table></td>
                          </tr>
                          
                          <tr>

                             <td colspan="2"><div id="boxtermodeuso"><strong>TERMOS DE USO</strong> <br /><br />

Este documento integra um conjunto de ações que  o Uclassificados estabeleceu sobre privacidade e segurança de dados, e visa informar as responsabilidades, deveres e obrigações que todo internauta assume ao acessar o Portal Uclassificados, sendo regido pelas condições abaixo transcritas:<br /><br />
<strong>DEFINIÇÕES:</strong><br /><br />

    * Classificam-se como “internauta” todas as pessoas que de alguma forma acessam o Portal Uclassificados, clientes do Uclassificados ou não.<br />
    * Classificam-se como “usuários” todas as pessoas que se cadastram neste Portal e recebem uma identificação individual e exclusiva.<br />
    * Classificam-se como “anunciantes” as pessoas ou empresas que veiculam seus anúncios ou publicidade no Portal do Uclassificados.<br /><br />

Os internautas e usuários devem ler com atenção os termos abaixo antes de acessar ou usar o Uclassificados, pois seu acesso ou uso implica em concordância com tais termos. O Uclassificados e os demais participantes deste portal somente fornecerão ao internauta ou usuário informações e serviços mediante expressa concordância aos termos, condições e informações aqui contidas, assim como aos demais documentos incorporados a ele por referência. O uso do Uclassificados significa a total concordância com tais termos, condições e informações.<br /><br />

O Uclassificados veicula anúncios advindos de diversos anunciantes e, portanto, não atua como prestador de serviços de consultoria ou ainda intermediário ou participante em nenhum negócio entre o internauta/usuário e o(s) anunciante(s).<br /><br />

Dessa forma, o Uclassificados não assume responsabilidade por nenhuma conseqüência que possa advir de qualquer relação entre o internauta/usuário e o(s) anunciante(s), seja ela direta ou indireta. Assim, o Uclassificados não é responsável por qualquer ação ou omissão do internauta ou usuário baseada nas informações, anúncios, fotos, vídeos ou outros materiais veiculados no Portal Uclassificados.<br /><br />

O Uclassificados informa que as imagens utilizadas pelo Portal, para ilustração do website, reportagens e outros, são meramente ilustrativas e sem fins comerciais.<br /><br />

Adicionalmente, o Uclassificados envida seus melhores esforços para manter o portal sempre atualizado, preciso e completo, mas não se responsabiliza por imprecisão, erro, fraude, inexatidão ou divergência nos dados, fotos e vídeos ou outros materiais relacionados a anúncios ou à imprecisão das informações aqui contidas.<br /><br />

Por isto, nos casos em que um ou mais internauta, usuário ou algum terceiro iniciem qualquer tipo de reclamação ou ação legal contra um ou mais anunciantes, todos os envolvidos nas reclamações ou ações devem eximir de toda responsabilidade o Uclassificados e seus funcionários, agentes, operários, representantes e procuradores.<br /><br />

O Uclassificados também não se responsabiliza pelas obrigações tributárias que recaiam nas atividades entre usuários e anunciantes do Uclassificados. Assim, ao adquirir algum bem, o consumidor deverá exigir nota fiscal do vendedor, a menos que este esteja legalmente dispensado de fornecê-la.<br /><br />

Recomenda-se que na Internet toda transação seja realizada com cautela e bom senso redobrados. O usuário deverá avaliar os riscos das negociações, levando em consideração que pode estar, eventualmente, lidando com menores de idade ou pessoas valendo-se de falsas identidades.<br /><br />

Por meio deste Termo de Uso, o usuário aceita ser identificado pelo sistema do Uclassificados, através, por exemplo, do uso de "cookies" ou outras tecnologias, sendo certo que tal política visa à melhoria contínua dos serviços prestados pelo Uclassificados. Mais informações podem ser obtidas através da Política de Privacidade do Uclassificados.<br /><br />

Caso o internauta ou usuário acesse o site de parceiros, patrocinadores, anunciantes e demais sites que sejam acessados através do Portal Uclassificados, é possível que haja solicitação de informações financeiras e/ou pessoais. Entretanto, tais informações não estarão sendo enviadas pelo usuário ao Uclassificados, e sim diretamente ao solicitante, não tendo o Uclassificados, portanto, qualquer responsabilidade pela utilização e manejo dessa informação.<br /><br />
<strong>OS INTERNAUTAS E USUÁRIOS QUE ACESSAM O PORTAL Uclassificados OBRIGAM-SE</strong><br /><br />

    * Não utilizar o Portal do Uclassificados com qualquer propósito criminoso ou ilegal;<br />
    * Não enviar ou transmitir quaisquer tipos de informações que induzam, incitem ou resultem em atitudes discriminatórias, mensagens violentas ou delituosas que atentem contra a moral e bons costumes e que contrariam a ordem pública;<br />
    * Não cadastrar-se com informações falsas ou de propriedade de terceiros;<br />
    * Não enviar ou transmitir qualquer tipo de informação que seja de propriedade de terceiros;<br />
    * Não alterar, apagar ou corromper dados e informações de terceiros;<br />
    * Não violar a privacidade de outros internautas ou usuários;<br />
    * Não enviar ou transmitir arquivos com vírus de computador, com conteúdo destrutivo, invasivo ou que causem dano permanente ou temporário nos equipamentos do destinatário, do Uclassificados ou no Portal;<br />
    * Não utilizar endereços de computadores, de rede ou de correio eletrônico falsos;<br />
    * Não violar o direito autoral de terceiros, por meio de qualquer tipo de reprodução de material, sem a prévia autorização do proprietário;<br />
    * Não utilizar os dados para contato de anunciantes com outro propósito que não seja o de encaminhar proposta comercial;<br />
    * Não utilizar os produtos e/ou serviços disponíveis neste Portal para fins diversos daqueles a que se destinam;<br />
    * Não utilizar o Portal para fins outros além daqueles que ordinariamente se espera de um internauta e/ou usuário interessado no Uclassificados.<br /><br />


<strong>RESPONSABILIDADES DO INTERNAUTA/USUÁRIO:</strong><br /><br />

    * Ser cuidadoso com os dados de sua identificação individual sempre que acessar a Internet, informando-os apenas em operações em que exista a proteção de dados;<br />
    * Fornecer informações verídicas e de sua titularidade;<br />
    * Ser responsável por qualquer tipo de informação ou afirmação originadas com seu nome de usuário e senha;<br />
    * Manter em sigilo a sua identificação de usuário (nome e senha);<br />
    * Desconectar sua conta do Portal Uclassificados tão logo deixe de acessá-lo, principalmente se dividir o computador com outra pessoa;<br />
    * Configurar seu equipamento de forma a protegê-lo de eventuais invasões que resultem em propagação de vírus;<br />
    * Cumprir rigorosamente todas as determinações deste Termo de Uso.<br /><br />


<strong>ORDENAÇÃO DOS ANÚNCIOS:</strong><br /><br />

Os anúncios de veículos automotores são divulgados no Portal Uclassificados levando-se em consideração o veículo anunciado, a prioridade da modalidade de anúncio contratada pelo anunciante e o melhor preço ofertado ao internauta/usuário. Leva-se ainda em consideração para efeito de ordenação dos anúncios a data e a hora de cadastramento do anúncio.<br /><br />
PROPRIEDADE INTELECTUAL, DIREITOS AUTORAIS E DE MARCAS COMERCIAIS<br /><br />

A propriedade intelectual de todo o material apresentando no Portal é de titularidade da Uclassificados – ou de seus clientes, parceiros e fornecedores –, incluindo marcas, logotipos, produtos, sistemas, denominações de serviços, programas, bases de dados, imagens, arquivos ou materiais de qualquer outra espécie e que têm contratualmente autorizadas as suas veiculações neste Portal. É proibida, sem a prévia autorização por escrito dos responsáveis acima identificados, a reprodução de qualquer material do Portal Uclassificados, entendendo-se por reprodução todas as formas possíveis de cópia e distribuição/veiculação.<br /><br />

As marcas comerciais apresentadas no Portal são de propriedade do Uclassificados ou de seus clientes, parceiros ou fornecedores, sendo que a simples apresentação das marcas no Portal não poderá ser interpretada como concessão, sendo igualmente proibida a utilização ou qualquer tipo de reprodução de tais marcas comerciais.<br /><br />

O uso indevido de propriedade intelectual ou de marcas comerciais apresentadas no Portal Uclassificados será caracterizado como violação das leis sobre direitos autorais e/ou de marcas comerciais e sujeitará o infrator às sanções judiciais cabíveis, sem prejuízo de indenização pelos prejuízos causados à Uclassificados ou terceiros.<br /><br />
<strong>RISCOS TECNOLÓGICOS</strong><br /><br />

Todos os riscos derivados da utilização do Uclassificados são do usuário. Se o seu uso resultar na necessidade de serviços ou reposição de material, propriedade, equipamento ou informação do usuário, o Uclassificados e suas afiliadas não serão responsáveis por tais custos.<br /><br />

As informações, "software", produtos, valores e serviços publicados neste portal podem conter erros tipográficos ou imprecisões. Alterações e ajustes das informações são realizados periodicamente.<br /><br />


Em nenhum caso o Uclassificados será responsabilizado por qualquer dano direto, indireto, incidental, especial ou como conseqüência de quaisquer fatos resultantes do uso do portal ou da inabilidade de uso deste, ou ainda por quaisquer informações, produtos ou serviços obtidos através dele ou em decorrência do seu uso.<br /><br />
<strong>MUDANÇAS NO PORTAL</strong><br /><br />

O Uclassificados, suas afiliadas e seus fornecedores poderão fazer mudanças nas informações, serviços, produtos e outros materiais do portal, ou ainda encerrar as atividades, a qualquer momento sem nenhuma notificação prévia ao usuário e sem possibilidade de indenização.<br /><br />
<strong>INFRAÇÃO DO TERMO DE USO DO PORTAL Uclassificados</strong><br /><br />

O internauta/usuário que violar o presente Termo de Uso será notificado a cessar a prática irregular, sem prejuízo das cominações legais que tais irregularidades venham a dar causa, podendo o serviço contratado ser interrompido até sua completa solução.<br /><br />

<strong>ACEITAÇÃO DO TERMO DE USO DO PORTAL Uclassificados</strong><br /><br />

A utilização do Portal da Uclassificados caracteriza que o internauta leu, entendeu e concorda com as condições previstas neste Termo de Uso. Caso o internauta não concorde com as condições previstas no referido Termo, não deverá usar este Portal.<br />

A Uclassificados poderá alterar este Termo de Uso a qualquer momento. As alterações serão veiculadas nesse espaço. Solicitamos a leitura periódica deste Termo como meio de se cientificar das responsabilidades, deveres e obrigações que o internauta assume ao utilizar o Portal Uclassificados.<br /><br />
<strong>DÚVIDAS E SUGESTÕES</strong><br /><br />

Caso haja qualquer dúvida ou sugestão sobre estes Termos de Uso, escreva para: contato@ururau.com.br.<br /></div></td>
                           </tr>                                                     
                           </table></td>
                          </tr>

                      </table></td>
                  </tr>

                  <tr>

                    <td width="362" height="25" bgcolor="#FFFFFF"><div align="center">
                    
                    <?php
                    $nome = "uclassificados";        
			        // Recebe concatenado o nome da pessoa + o tempo
			        $aux = $nome.time();
        	        // Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
			        $tx_senha = substr(md5($aux),0,8);
					?>

                      <input type="hidden" name="id" value= " <?php  echo $id; ?>" />
                      
                      <input type="hidden" name="tx_senha" value= "<?php echo $tx_senha;?>" />
                      
                      <input type="hidden" name="txtpacote" id="txtpacote" value= "Free" />
                      
                      <input type="hidden" name="txttipopct" id="txttipopct" value= "registrado" />
                      
                      <input type="hidden" name="acao" value = "<?php  if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />

                      <input type="hidden" name="pagina" value="<?php  if ($pagina!= "") echo $pagina; else echo $lin ?>" />

                      <input name="button" type="image" value="<?php  if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" onclick="return critica_cadastro()" src="imagens/botaoaceitartermos.png" />

                    </div></td>                   
                   

                    <td width="323" bgcolor="#FFFFFF">
                                          
                   <a href="index.php?link=1"><img src="imagens/botaoNAOaceitartermos.png" border="0" /></a>
                    
                    </td>
                  </tr>

                <tr><td colspan="2"></form>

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

