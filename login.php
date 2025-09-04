<?php $pagina= $_GET["pagina"];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>www.mjailton.com.br</title>
</head>

<body>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<table width="100%" height="100%" border="0" align="left" cellpadding="0" cellspacing="0">
  <tr>
    <td align="center" valign="middle"><table width="261" height="239" border="0" align="center" cellpadding="0" cellspacing="0" id="Table_01">
      <tr>
        <td width="261" height="22" background="admin/imagens/login_01.jpg">&nbsp;</td>
      </tr>
      <tr>
        <td width="261" height="56" background="admin/imagens/login_02.jpg">&nbsp;</td>
      </tr>
      <tr>
        <td height="78" background="admin/imagens/login_04.jpg"><table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="2%">&nbsp;</td>
            <td width="78%">
			
			<script language="javascript">
			 function critica()
			 {
			   if (document.frmlogin.txt_login.value == "")
			   {
			     alert("O campo login é obrigatório");
				 document.frmlogin.txt_login.focus();
				 return(false);
			   
			   }
			   
			   if (document.frmlogin.txt_senha.value == "")
			   {
			     alert("O campo senha é obrigatório");
				 document.frmlogin.txt_senha.focus();
				 return(false);
			   
			   }
			   
			   return(true);			 
			 
			 }
			 
			 </script>
                    <form action="logar.php" method="post" name="frmlogin" id="login" onsubmit="return critica()">
                      <table width="163" border="0" align="center" cellpadding="2" cellspacing="0">
                        <caption>
                        <b>Administra&ccedil;&atilde;o:</b>
                        </caption>
                        <tr>
                          <td width="35">Email:</td>
                          <td width="120"><input name="txt_email" type="text" /></td>
                        </tr>
                        <tr>
                          <td>Senha:</td>
                          <td><input name="txt_senha" type="password" /></td>
                        </tr>
                        <tr>
                          <td colspan="2" align="right"><input type="hidden" name="pagina" value="<?php echo $pagina; ?>" />
                          <input type="submit" name="Submit" value="Entrar" /></td>
                        </tr>
                      </table>

                  </form>	  


				  </td>
            <td width="20%">&nbsp;</td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td width="261" height="83" background="admin/imagens/login_05.jpg">&nbsp;</td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
</html>
