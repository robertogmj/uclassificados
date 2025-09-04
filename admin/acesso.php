<?php session_start() ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="acesso.php?enviado=ok">
  <p>email:
    <label>
    <input name="txt_email" type="text" id="txt_email" />
    </label>
  </p>
  <p>Senha: 
    <input name="txt_senha" type="text" id="txt_senha" />
</p>
  <p>
    <input type="submit" name="Submit" value="enviar" />
  </p>
</form>
<?php
if ($_GET["enviado"] == "ok") {

	$email = $_POST["txt_email"];
	$senha = $_POST["txt_senha"];
	
	$_SESSION["sessao_email"] = $email;
	$_SESSION["sessao_senha"] = $senha;
	
	echo "a sessão foi criada";


}
?>
<br />
<a href="versession.php"> ver sessão </a> <br />
<a href="destruir.php"> logout </a> 
</body>
</html>
