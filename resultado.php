<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>

<style>
body {
	margin:0;
	padding:40px;
	background:#fff;
	font:70% Arial, Helvetica, sans-serif;
	color:#555;
	line-height:180%;
}

h1{
	font-size:180%;
	font-weight:normal;
	color:#555;
}


/* DEFINITION LIST PROGRESS BAR */

dl, dt, dd{margin:0;padding:0;}

dd{
	width:216px;
	height:41px;
	background:url(imagens/bg_bar.gif) no-repeat 0 0;
	position:relative;
}
dd span{
	position:absolute;
	display:block;
	width:200px;
	height:25px;
	background:url(imagens/bar.gif) no-repeat 0 0;
	top:8px;
	left:8px;
	overflow:hidden;
	text-indent:-8000px;
}
dd em{
	position:absolute;
	display:block;
	width:200px;
	height:25px;
	background:url(imagens/bg_cover.gif) repeat-x;
	top:0;
}


/* SINGLE PROGRESS BAR */

.progressBar{
	width:216px;
	height:41px;
	background:url(imagens/bg_bar.gif) no-repeat 0 0;
	position:relative;
}
.progressBar span{
	position:absolute;
	display:block;
	width:200px;
	height:25px;
	background:url(imagens/bar.gif) no-repeat 0 0;
	top:8px;
	left:8px;
	overflow:hidden;
	text-indent:-8000px;
}
.progressBar em{
	position:absolute;
	display:block;
	width:200px;
	height:25px;
	background:url(imagens/bg_cover.gif) repeat-x 0 0;
	top:0;
}

</style>
</head>

<body>

			<?php
					$id_pergunta = $_GET["id_pergunta"];
					
					$sql 	= mysql_query("SELECT * FROM pergunta WHERE id_pergunta = '$id_pergunta'");
					$linha 	= mysql_fetch_array($sql);
					
					$pergunta    	= $linha[pergunta];
					$id_pergunta 	= $linha[id_pergunta];
					$totalgeral		= $linha[totalgeral];				
					
			echo "$pergunta  - total de votos: $totalgeral"; 
			?>
	<dl>
			<?php 
				$sql_res = mysql_query("SELECT * FROM resposta WHERE id_pergunta = '$id_pergunta'");
				while ($coluna  = mysql_fetch_array($sql_res)){
				
				if($totalgeral != 0)
				{
					$valor		= $coluna[totalvotos] * 100 / $totalgeral;
				}
				else
				{
					$valor =0;
				}
				$valor		= number_format($valor, -1);
				
			?>
			
		<dt><?php echo " $coluna[resposta]  ($valor%   - $coluna[totalvotos] votos)"; ?></dt>
		<dd>
			<span><em <?php echo "style=left:$valor%"; ?>>80%</em></span>
		</dd>
		<?php } ?>
	</dl>
	
</body>
</html>
