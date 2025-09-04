<?php 
session_start();

$txt_login = $_SESSION["txt_login"];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<style type="text/css">
<!--
.style2 {font-size: 10px}
.style3 {
font-family:Arial, Helvetica, sans-serif;
	font-size: 18px;
	font-weight: bold;
}
.style4 {
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	font-size: 14px;
}
-->
</style>
<link href="estilo.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
.style5 {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 10px;
}
-->
</style>
</head>

<body>
<table width="100%" border="0" cellpadding="0">
  <tr>
    
  </tr>
  <tr>
    <td><table width="779" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td><table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">
            <tr>
              <td width="27%"><a href="principal.php?link=1"><img src="../imagens/logo-ururau.jpg" width="210" height="117" border="0" /></a></td>
              <td width="71%"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td colspan="2" align="right"></td>
                  </tr>
                  <tr>
                    <td width="64%" align="center"><span class="style3">Painel de Controle</span></td>
                    <td width="36%" align="right"><img src="imagens/tit.jpg" width="186" /></td>
                  </tr>
                  
                  <tr>
                    <td colspan="2"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                        <tr>
                          <td width="100%" height="30" bgcolor="#CCCCCC"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td width="49%" align="center"><div align="left"><span class="style2"><strong>&nbsp;&nbsp;&nbsp;login:</strong></span> <span class="style5"><?php echo $_SESSION[cliente][NOME]; ?> - <?php echo $_SESSION["txt_user"]; ?></span></div></td>
                              <td width="51%">                              
                              <span class="style2"><strong>Data:</strong> </span> 
                                <span class="style5">
                                <?php 
					$dia_da_semana = array("domingo", "segunda", "ter&ccedil;a", "quarta", "quinta", "sexta", "s&aacute;bado");				
					$num_dia = date(w);
					$dia_extenso = $dia_da_semana[$num_dia];
				
				echo $dia_extenso." ,".date("d/m/Y");?>
                                </span></span><span class="style2"> - <b> hora: </b> </span><span class="style5"><?php echo date("H:i"); ?></span><span class="style2">- <b> IP: </b> </span><span class="style5"><?php echo getenv("REMOTE_ADDR");	?></span></td>
                            </tr>
                          </table></td>
                        </tr>
                        <tr>
                          <td align="right">&nbsp;</td>
                        </tr>
                        <tr>
                          <td align="right">&nbsp;</td>
                        </tr>
                    </table></td>
                  </tr>
                  <tr>
                    <td colspan="2"></td>
                  </tr>
              </table></td>
              <td width="2%">&nbsp;</td>
            </tr>
        </table></td>
      </tr>
      <tr>
        <td height="27"><img src="imagens/menu1.gif" width="778" height="27" border="0" usemap="#MapMap" /></td>
      </tr>
    </table>
      <map name="MapMap" id="MapMap">
        <area shape="rect" coords="21,3,153,23" href="principal.php?link=1" /><area shape="rect" coords="662,2,761,26" href="index.php?link=18"/>
      </map></td>
  </tr>
</table>
<map name="Map" id="Map">
<area shape="rect" coords="10,1,137,26" href="#" />
</map></body>
</html>
