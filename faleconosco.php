<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="620"><script language="JavaScript" type="text/javascript">
			 function critica()
			 {
			   if (document.frmemail.nome.value == "")
			   {
			     alert("O campo nome &eacute; obrigat&oacute;rio");
				 document.frmemail.nome.focus();
				 return(false);
			   
			   }
			   
			   if (document.frmemail.tx_email.value == "")
			   {
			     alert("O campo email &eacute; obrigat&oacute;rio");
				 document.frmemail.tx_email.focus();
				 return(false);
			   
			   }
			   
			   if (document.frmemail.txt_fone.value == "")
			   {
			     alert("O campo fone &eacute; obrigat&oacute;rio, n&oacute;s precisamos dele para entrar em contato");
				 document.frmemail.txt_fone.focus();
				 return(false);
			   
			   }
			   
			   if (document.frmemail.txt_msn.value == "")
			   {
			     alert("O campo mensagem &eacute; obrigat&oacute;rio");
				 document.frmemail.txt_msn.focus();
				 return(false);
			   
			   }
			   return(true);			 
			 
			 }
			 
			 </script>
        <form action="enviocontato.php" method="post"  name="frmemail" id="frmemail" onsubmit="return critica()">
          <p>&nbsp;</p>
          <table width="87%" border="0" align="center" cellpadding="0" cellspacing="0">
            <tr>
              <td class="detalhesdescricaoanuncio" colspan="2"><p><strong>Contato<br />
                </strong>Obrigado por seu interesse em nossos produtos ou servi&ccedil;os.&nbsp;<br />
              Utilize o formul&aacute;rio para entrar em contato conosco. </p>
              <hr size="1" color="#CCCCCC" /></p></td>
            </tr>
            <tr>
              <td class="detalhesdescricaoanuncio" width="8%"><font color="#000000"> Telefone:</font></td>
              <td class="detalhesdescricaoanuncio" width="92%">(22) 9897-3770 / (22) 9882-4880</td>
            </tr>
            <tr>
              <td class="detalhesdescricaoanuncio" ><font color="#000000">Email:</font></td>
              <td class="detalhesdescricaoanuncio">contato@classificados.ururau.com.br</td>
            </tr>
            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
            <tr>
              <td colspan="2" align="left"><table border="0" align="center" cellspacing="1" bgcolor="#660000">                
                <tr>
                  <td bgcolor="#FFFFFF"><table border="0" align="center" cellspacing="5">
                  <tr>
                        <td class="detalhescats"><strong>Envie sua mensagem</strong></td>
                        </tr>
                      <tr>
                        <td class="detalhesdescricaoanuncio"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif">Nome</font><font size="2" face="Verdana, Arial, Helvetica, sans-serif">:</font></td>
                        <td><input name="txt_nome" type="text" id="txt_nome" size="35" /></td>
                      </tr>
                      <tr>
                        <td class="detalhesdescricaoanuncio"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif">E-mail:</font></td>
                        <td><input name="txt_email" type="text" id="txt_email" size="35" /></td>
                      </tr>
                      <tr>
                        <td class="detalhesdescricaoanuncio"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif">Fone:</font></td>
                        <td><input name="txt_fone" type="text" id="txt_fone" size="35" /></td>
                      </tr>
                      <tr>
                        <td valign="top" class="detalhesdescricaoanuncio"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif">Mensagem:</font></td>
                        <td><textarea name="txt_msn" cols="27" rows="5" id="txt_msn"></textarea></td>
                      </tr>
                      <tr>
                        <td>&nbsp;</td>
                        <td class="detalhesdescricaoanuncio"><input type="submit" name="BTEnvia" value="     Enviar     " />
                            <input type="reset" name="BTApaga" value="     Limpar     " />
                        </td>
                      </tr>
                  </table></td>
                </tr>
              </table></td>
            </tr>
            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
          </table>
          <p><br />              		  
          </p>
          <p>&nbsp;</p>
      </form></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>


