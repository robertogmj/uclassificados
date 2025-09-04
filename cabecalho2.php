<?php 
session_start();
?>
<div id="div_cabecalho">
<div id="div_logotop"><a href="index.php"><img src="images/logouclassificados.jpg" border="0"/></a></div>
<div id="banner_topo" style="float:right"><?php
$sql = mysql_query("SELECT * FROM banner WHERE ativo = 'S' ORDER BY RAND() limit 0,1"); ?>
<a href="http://<?php echo @mysql_result($sql,0,site) ?>" title="<?php echo @mysql_result($sql,0,descricao) ?>">
<?php echo "<img src=admin/banner/".@mysql_result($sql,0,nomearquivo)." width=150 height=150 border=0 />" ?>
</div>
<div id="banner_topo" style="float:right"><?php
$sql = mysql_query("SELECT * FROM banner WHERE ativo = 'S' ORDER BY RAND() limit 0,1"); ?>
<a href="http://<?php echo @mysql_result($sql,0,site) ?>" title="<?php echo @mysql_result($sql,0,descricao) ?>">
<?php echo "<img src=admin/banner/".@mysql_result($sql,0,nomearquivo)." width=150 height=150 border=0 />" ?>
</div>
<div id="banner_topo" style="float:right"><?php
$sql = mysql_query("SELECT * FROM banner WHERE ativo = 'S' ORDER BY RAND() limit 0,1"); ?>
<a href="http://<?php echo @mysql_result($sql,0,site) ?>" title="<?php echo @mysql_result($sql,0,descricao) ?>">
<?php echo "<img src=admin/banner/".@mysql_result($sql,0,nomearquivo)." width=150 height=150 border=0 />" ?>
</div>
<div id="banner_topo" style="float:right"><?php
$sql = mysql_query("SELECT * FROM banner WHERE ativo = 'S' ORDER BY RAND() limit 0,1"); ?>
<a href="http://<?php echo @mysql_result($sql,0,site) ?>" title="<?php echo @mysql_result($sql,0,descricao) ?>">
<?php echo "<img src=admin/banner/".@mysql_result($sql,0,nomearquivo)." width=150 height=150 border=0 />" ?>
</div>
</div>
<div id="menubase">
	<div id="menuhorizontal">
    <ul id="menu">
       <li><a href="index.php?link=1">Pagina Inicial</a></li>
       <li><a href="index.php?link=4">Meu Cadastro</a></li>
       <li><a href="index.php?link=1">Como Funciona?</a></li>
       <li><a href="index.php?link=7">Fale Conosco</a></li>     
       <li><a href="admin/principal.php?link=1">Painel de Controle</a></li>
	</ul></div></div>
<div id="barra_topo">
	<?php 
	if (!isset($_SESSION[cliente][NOME])) 
	{	
		echo "Usuário não logado "; 
	}
	else 
	{
	    echo "Seja bem vindo: " .$_SESSION[cliente][NOME]; 
	}	
		?>
        
          -  Data: <?php $dia_da_semana = array("domingo", "segunda", "ter&ccedil;a", "quarta", "quinta", "sexta", "s&aacute;bado");$num_dia = date(w); $dia_extenso = $dia_da_semana[$num_dia]; echo $dia_extenso." ,".date("d/m/Y");?> hora: <?php echo date("H:i"); ?> - IP: <?php echo getenv("REMOTE_ADDR");	?>
<div id="logout" style="float:right;"><a href="index.php?link=18">Sair</a></div>
</div>

