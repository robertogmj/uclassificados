<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>jQuery Limit Plugin - Limitar caracteres de textareas com jQuery</title>
<style type="text/css">
	#superbanner {height:90px; margin:15px auto; width:728px}
	p {font:1.8em Geneva, Arial, Helvetica, sans-serif}
	textarea {width: 300px; height: 100px; border: 1px solid #333; background: #ffe; padding: 1em; font: normal 0.7em Arial, sans-serif;}
</style>
<script type="text/javascript" src="../jquery.js"></script>
<script type="text/javascript" src="jquery.limit-1.0.source.js"></script>
<script type="text/javascript">
	$(document).ready(function(){
		$('textarea').limit('140','#left');
	});
</script>
</head>
<body>

<div id="superbanner">
<script type="text/javascript"><!--
	google_ad_client = "pub-3938964778143894";
	/* 728x90 */
	google_ad_slot = "6466199844";
	google_ad_width = 728;
	google_ad_height = 90;
	//-->
</script>
<script type="text/javascript" src="http://pagead2.googlesyndication.com/pagead/show_ads.js"></script>
</div>

	<p>Ainda restam <span id="left"></span> caracteres a serem digitados.</p>
    <textarea>Lorem ipsum dolor sit amet,</textarea>
    
    <p>Post: <a href="http://www.cssnolanche.com.br/contar-e-limitar-caracteres-em-textarea/" title="Contar e limitar caracteres em textareas" rel="alternate">Contar e limitar caracteres em textareas</a></p>

    
<script type="text/javascript">
	var gaJsHost = (("https:" == document.location.protocol) ? "https://ssl." : "http://www.");
	document.write(unescape("%3Cscript src='" + gaJsHost + "google-analytics.com/ga.js' type='text/javascript'%3E%3C/script%3E"));
</script>
<script type="text/javascript">
	var pageTracker = _gat._getTracker("UA-294778-3");
	pageTracker._trackPageview();
</script>

</body>
</html>