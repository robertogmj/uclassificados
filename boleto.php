<?php

		$nome = "uclassificados";
        
        // Recebe concatenado o nome da pessoa + o tempo
        $aux = $nome.time();
        
        // Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
        $senha = substr(md5($aux),0,6);
        
        echo $senha;
		
?>
