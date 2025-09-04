<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>Untitled Document</title>

<script language="javascript" type="text/javascript">
function critica(){
		
		if(document.form_mudasenha.tx_email.value==""){
			alert("O campo email e obrigatorio");
			document.form_cliente.tx_email.focus();
			return(false);
		}
								    			
		if(document.form_mudasenha.tx_email.value.indexOf('@') == - 1 || document.form_cliente.tx_email.indexOf('.') == - 1){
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

<table width="42%" border="0" cellspacing="3" cellpadding="3" style="padding:5px;">
<form id="form_mudasenha" name="form_mudasenha" method="post" action="op_cliente.php"  onsubmit="return critica()" >

                         <tr>

                          <td width="15%" bgcolor="#F9F9F9"><span class="style1">Email Cadastrado:</span></td>

                          <td width="85%" bgcolor="#F9F9F9"><input name="tx_email" type="text" id="tx_email" size="40" /></td>
                        </tr>
                        <tr><td colspan="2" align="center">
                        <input type="hidden" name="acao" value = "NovaSenha" />
                        <input name="button" type="submit" value="Mudar Senha" /> 
</form>
                        </td></tr>
</table>


</body>

</html>

