<?php
session_start();

unset($_SESSION["sessao_email"]);
unset($_SESSION["sessao_senha"]);
?>
<a href="acesso.php"> logar </a> <br>
<a href="versession.php"> acessar </a> <br>
<a href="destruir.php"> logout </a> 