<?php
session_start();

unset($_SESSION["txt_login"]);

unset($_SESSION["txt_senha"]);

unset($_SESSION["cliente"]);

session_destroy();

echo "
<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=1'>
<script type \"text/JavaScript\">
alert(\"Você saiu de nosso sistema com sucesso, agora já pode fechar o navegador com segurança. Esperamos vê-lo em breve por aqui.\");
</script>
<script type = 'text/javascript'> location.href = 'index.php?link=1'</script>";

?>