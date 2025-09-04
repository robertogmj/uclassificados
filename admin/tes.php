<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>

<script language="JavaScript" type="text/JavaScript">
<!--
function MM_jumpMenu(targ,selObj,restore){ //v3.0
 eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
 if (restore) selObj.selectedIndex=0;
}



//-->
</script>
</head>

<body>
<form action="" method="post" name="geral" id="geral">
 Selecione o que deseja: 
   <select name="qualsite" onChange="MM_jumpMenu('parent',this,0)">
     <option value="http://www.uol.com.br">UOL</option>
     <option value="http://www.google.com.br">GOOGLE</option>
     <option value="http://www.pbn.com.br">Paraiba Noticias</option>
     <option>unnamed1</option>
   </select>
   <input type="button" name="enviar" value="IR" onClick="MM_jumpMenuGo('qualsite','parent',0)">
</form>
</body>
</html>
