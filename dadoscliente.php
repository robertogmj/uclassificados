<?php 
	if (!isset($_SESSION[cliente][EMAIL])) $logado="N"; else $logado="S";?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<table width="80%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>
	
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td><div align="center"></div></td>
      </tr>
	  
      <tr>
        <td><table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#000000">
          <?php  if ($logado=="S") { ?>
		  <tr>
            <td colspan="3"><div align="center"><strong>DADOS PARA ENTREGA</strong></div></td>
            </tr>
          <tr>
            <td colspan="3"><strong>Nome:</strong><?php  echo  $_SESSION[cliente][NOME]; ?></td>
          </tr>
          <tr>
            <td colspan="3"><strong>Endere&ccedil;o:</strong><?php   echo $_SESSION[cliente][ENDERECO]; ?></td>
            </tr>
          <tr>
            <td colspan="3"><strong>Bairro:</strong><?php  echo  $_SESSION[cliente][BAIRRO]; ?></td>
            </tr>
          <tr>
            <td colspan="3"><strong>Cidade</strong><?php  echo  $_SESSION[cliente][CIDADE]; ?></td>
            </tr>
          <tr>
            <td width="28%"><strong>Cep:</strong><?php  echo $_SESSION[cliente][CEP]; ?></td>
            <td width="36%"><strong>Estado:</strong><?php  echo $_SESSION[cliente][UF]; ?></td>
            <td width="36%"><strong>Fone:</strong><?php  echo $_SESSION[cliente][FONE]; ?></td>
          </tr>
          <tr>
            <td colspan="3"><strong>Email:</strong><?php  echo $_SESSION[cliente][EMAIL]; ?></td>
            </tr>
          <tr>
            <td colspan="3"><div align="center"><a href="index.php?link=13"><img src="imagens/prosseguir.gif" width="106" height="19" border="0" /></a></div></td>
          </tr>
			
        </table>
		  <p>
		    <?php  } elseif ($logado="N") { ?>		
	      </p>
		  <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td><p>Para efetuar a compra &eacute; necess&aacute;rio logar-se,</p>
                <p>se voc&ecirc; j&aacute; &eacute; nosso cliente <a href="index.php?link=11&amp;pagina=12">clique aqui </a>para efetuar o seu login </p>
                <p>se ainda n&atilde;o &eacute; cadastrado<a href="index.php?link=4&amp;pagina=12"> clique aqui</a> para efetuar o cadastro </p></td>
            </tr>
          </table>
		  <?php  } ?>		  
		  <p>&nbsp;</p>
		  <p>&nbsp;</p></td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
</html>
