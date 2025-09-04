<?php


$arquivo = isset($_FILES["foto"]) ? $_FILES["foto"] : FALSE;


$config = array();
$config["tamanho"] =1068883;
$config["largura"] = 350;
$config["altura"]=250;
$config["diretorio"] = "fotos/";



function nome($extensao)
{
	global $config;
	
	$temp = substr(md5(uniqid(time())),0,10);
	$imagem_nome = $temp . "." . $extensao;
	
	
	if (file_exists($config["diretorio"] . $imagem_nome))
	{
		$imagem_nome = nome($extensao);
	}
	
	return $imagem_nome;

}

if ($arquivo)
{
	$erro = array();	
	
	if(!eregi("^image\/(pjpeg|jpeg|png|gif|bmp)$", $arquivo["type"]))
	{
		$erro[] = "arquivo em formato inválido! a imagem deve ser jpg, jpeg, bmp, gif ou png";
	
	}
	else
	{
		if($arquivo["size"] > $config["tamanho"])
		{
			$erro[] = "Arquivo maior do que o permitido!, a imagem deveser no máximo " . $config["tamanho"] . "bytes";
		}
		
		$tamanhos = getimagesize($arquivo["tmp_name"]);
		
		if($tamanhos[0] > $config["largura"])
		{
			$erro[] = "largura maior que a permitida, a largura deve ser no máximo " . $config["largura"] . "pixels";
		}
		
		if ($tamanhaos[1] > $config["altura"])
		{
			$erro[] = "Altura é maior que a permitida, a altura deve ser no máximo " . $config["altura"]  . "pixels";
		}	
	
	}
	
	if (!sizeof($erro))
	
	{
		preg_match("/\.(gif|bmp|png|jpg|jpeg){1}$/i",$arquivo["name"],$ext);
		
		
		$imagem_nome = nome($ext[1]);
		$imagem_dir = $config["diretorio"] . $imagem_nome;
		
		move_uploaded_file($arquivo["tmp_name"], $imagem_dir);
		
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<?php if ($arquivo && !sizeof($erro))
{
	echo "imagem enviada com sucesso <BR>";
	
}

else
{
?>

<form action="<?php echo $PHP_SELF ?>" method="post" enctype="multipart/form-data" name="form1" id="form1">
  envie sua foto em foto gif, jpg, bmp ou png. <br /> a imagem n&atilde;o deve ser maior que <?php echo $config["tamanho"] ?>  e deve ter <?php echo $config["largura"] . "X" . $config["altura"] ?>  pixels. <br />
  <table width="286" border="1" align="center">
 <?php
 if(sizeof($erro))
 {
 	echo "acho ocorreram os seguintes erros:";
	foreach($erro as $err)
	{
		echo " - " .$err  ."<br>"; 
	}
	echo "</br>";
 } 
 ?>
    <tr>
      <td>foto 
        <label>
        <input name="foto" type="file" id="foto" />
      </label></td>
    </tr>
    <tr>
      <td><label>
        <div align="center">
          <input type="submit" name="Submit" value="ok" />
          </div>
      </label></td>
    </tr>
  </table>
</form>
<?php } ?>
</body>
</html>
