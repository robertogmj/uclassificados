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
<link href="estilos.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
.style4 {color: #990000}
-->
</style>
</head>

<body>

<table width="42%" border="0" cellspacing="0" cellpadding="0">
                         
                          <tr>

                             <td colspan="2"><div id="boxfunciona" class="detalhesdescricao">
<strong>Olá! Seja Bem Vindo ao Uclassificados</strong>, este tutorial vai orientá-lo e tirar suas possíveis dúvidas sobre o sistema do uclassificados.<br />
.<br />

<strong>Quem pode anunciar no uclassificados? </strong><br /><br />

Qualquer pessoa pode usar criar seu anuncio no uclassificados.<br /><br />

<strong>Quanto custa para anunciar no uclassificados? </strong> <br /><br />

Toda pessoa cadastrada no site pode criar até 2 anuncios gratuitamente, com 1 foto e duração de 5 dias, após estes 5 dias o anuncio é automaticamente desativado pelo sistema permitindo a pessoa cadastrada a criação de mais anúncios. <br /><br />

O uclassificados disponibiliza para os interessados diversos pacotes de anúncios que abrange desde um limite de 20 anuncios até um número ilimitado de anúncios, para nossos assinantes disponibilizamos também anúncios com até 5 imagens e prazo indeterminado do anuncio ativo no site, além de ter anúncios em destaque na pagina inicial do site. Interessados em assinar qualque um de nossos pacotes podem entrar em contato com nossa equipe para mais informações. <br /><br />

<strong>Que tipo de Produto pode ser anunciado no uclassificados? </strong><br /><br />

Qualquer produto pode ser anunciado no site, entretanto para mantermos uma organização no site dividimos os produtos em categorias ao anunciar seu produto procure selecionar a categoria e subcategoria que melhor se identifica com seu produto, para produtos sem categoria especifica utilize a categoria diversos.<br /><br />

<strong>Como faço para me cadastrar no uclassificados? </strong><br /><br />

Usufruir de todos os benefícios que o uclassificados lhe oferece é bem simples, basta realizar seu cadastro seguindo os passos abaixo.<br /><br />

- Com o uclassificados aberto clique na opção Meu Cadastro no menu superior.<br />
- Na pagina de cadastro irá aparecer um formulário onde você irá preencher seus dados como: nome, email, CPF, endereço e etc.<br />
- Após preencher todos os seus dados, Leia atentamente o Termo de Uso do uclassificados e se concordar clique no botão “Aceito os termos de uso, Realizar Cadastro”<br />
- Ao clicar irá aparecer uma mensagem informando que o seu registro foi realizado com sucesso e uma senha será enviada para o email que você informou em seu cadastro.<br />
- Agora você irá abrir o seu email, na caixa de entrada você localizará uma mensagem enviada pelo sistema confirmando o seu cadastro e lhe informando sua senha de acesso.<br />
- Com essa senha você poderá acessar o sistema o uclassificados.<br /><br />

<strong>Como Acesso o Sistema do uclassificados? </strong><br /><br />

Acessar o sistema do uclassificados é muito facil, basta seguir os passos abaixo.<br /><br />

- Com o uclassificados aberto clique na opção Meu Cadastro no menu superior<br />
- No formulário de acesso você irá digitar o seu login e senha de acesso<br />
- Clique no botão entrar<br />
- Repare agora que o seu nome irá aparecer na barra superior do site, pronto seu acesso ao sistema já foi realizado. <br /><br />

<strong>Esqueci minha senha o que faço agora? </strong><br /><br />

Fique tranqüilo caro cliente, o sistema do uclassificados possui um gerador automático de senha caso você esqueça sua senha, para conseguir uma nova senha basta seguir os passos abaixo.<br /><br />

- Com o uclassificados aberto clique na opção Meu Cadastro no menu superior.<br />
- Clique no link “Esqueci a Senha” <br />
- Na janela seguinte informe o seu email, este deverá ser o mesmo email informado no momento que você realizou o seu cadastro<br />
- Clique no Botão “Mudar Senha” <br />
- Pronto uma nova senha será enviada para o seu email e você poderá acessar o sistema do uclassificados normalmente.<br /><br />

<strong>Estou interessado em um anuncio o que devo fazer? </strong> <br /><br />

Buscando sempre uma agilidade e acessibilidade para seus clientes o uclassificados conta com um sistema dinâmico e extremamente simples onde com apenas 1 clique você poderá entrar em contato com o autor do anuncio de seu interesse, basta seguir os passos abaixo:<br /><br />

- Com o uclassificados aberto realize seu acesso<br />
- No anuncio de seu interesse clique no botaõ “detalhes” para ver o anuncio completo.<br />
- Agora basta clicar o Botão “Falar com Anunciante”<br /><br />

Pronto nosso sistema automaticamente entra em contato com o cliente lhe informando os seus dados de contato eo anuncio de seu interesse, você cliente receberá em seu email os dados de contato para entrar em contato com o anunciante.<br /><br />


<strong>O que é o Painel de Controle? </strong><br /><br />

O Painel de Controle é a central de informações de todos os clientes uclassificados, ao realizar seu acesso ao site você tem acesso ao Painel de Controle onde poderá criar, modificar ou excluir seus anúncios, alterar seu dados pessoais e acompanhar as estatísticas de seus anúncios.<br /><br />

<strong>Como atualizo meus dados pessoais ou altero minha senha? </strong><br /><br />

Ao realizar seu cadastro o sistema do uclassificados gera uma senha única para o cliente e lhe envia por email, no entanto para um melhor conforto, após o cliente realizar seu cadastro e efetuar seu acesso ao site poderá mudar senha para a senha que for da sua vontade. Para isso basta seguir os passos abaixo:<br /><br />

- Com o uclassificados aberto realize seu acesso<br />
- Clique na opção Painel de Controle no menu superior<br />
- No menu a esquerda clique na opção “Alterar dados pessoais” <br />
- Nesta tela você poderá alterar sua senha e atualizar seus dados pessoais como: endereço, telefone e etc. <br /><br />

<strong>Como Crio um Anuncio? </strong> <br /><br />

Criar um anuncio no uclassificados é bem fácil e rápido, siga os passos abaixo:<br /><br />

- Com o uclassificados aberto realize seu acesso<br />
- Clique em na opção “Painel de Controle” no menu superior<br />
- No Painel de Controle clique na opção “Listagem Geral” no menu a esquerda<br />
- Irá ser exibido uma listagem com todos os seus anúncios criados no uclassificados<br />
- Clique no botão “inserir”, localizado abaixo da listagem de anúncios<br />
- Selecione a Categoria de seu anuncio<br />
- Um formulário aparecerá na tela, siga prenchendo as informações de seu anuncio<br />
- Selecione uma Subcategoria<br />
- Digite o nome do produto que deseja anunciar<br />
- Clique no botão “selecionar arquivo” para selecionar em seu computador a foto do seu anuncio<br />
- Digite o Preço do seu Produto<br />
- Digite todas as informações que julgar necessárias para descrever seu produto<br />
- Após clique em Inserir<br /><br />

<span class="style4">Dicas Importantes:<br />
- A foto do seu anuncio deve ser menor de 500kbps, e o nome do arquivo não deve ser maior que 10 caracters, também não pode conter espaços, acentos ou sinais como: / * + . > < : / ? . O nome do arquivo deve conter apenas letras e números, para isso basta renomear o arquivo da foto antes de seleciona-lo. Arquivos fora deste padrão poderá não serem exibidos ao criar o anuncio. .<br />
- A descrição do seu anuncio não poderá ultrapassar 250 caracteres.<br />
- Ao criar seu anúncios ele será enviado a nossa equipe para verificação se tudo estiver ok ele será exibido no site em um prazo máximo de 24h uteis.<br />
<br />
</span>
<strong>Criei um anuncio mais ele não apareceu no site, o que faço? </strong><br />
<br />

Ao criar um novo anuncio o sistema o mantém desativado até que nossa equipe de moderadores possa verifica-lo e autorizar sua publicação, fique tranqüilo essa medida é para mantermos um site organizado, longe de fraudes e vírus. Em um prazo máximo de 24h úteis seu anuncio estará publicado.<br /><br />

<strong>Meu anuncio estava no site mas agora desapareceu, o que houve? </strong><br /><br />

Todo anuncio gratuito criado por clientes no uclassificados fica ativo por um período de 5 dias, após esse prazo o anuncio é automaticamente desativado, mas não fique triste você poderá criar outro anuncio. Lembrando que o anunciante gratuito pde ter até 2 anuncios publicados no site.<br /><br />

<strong>O que são as Estatísticas no Painel de Controle? </strong><br /><br />

As estatísticas é um ferramenta bem dinâmica para o anunciante, você poderá acompanhar em tempo real a popularidade de seus anúncios e saber quantas pessoas se interessaram por seu anuncio e pediram para entrar em contato, para ver suas estatísticas siga os passos abaixo:<br /><br />

- Com o uclassificados aberto realize seu acesso<br />
- Clique em na opção “Painel de Controle” no menu superior<br />
- No Painel de Controle clique na opção “Estatísticas” no menu a esquerda<br />
- Irá ser exibida uma listagem com o título do seu anúncios e quantos interessados seu anuncio já tem.<br /><br />

<strong>Mais dúvidas? </strong><br /><br />

Se ainda tiver alguma dúvida entre em contato com nossa equipe, teremos um enorme satisfação em lhe atende-lo.<br /><br />


</div></td>

                           </tr>
                           
</table>

</body>

</html>

