<?php

define('FRETE_PAC', '41106');
define('FRETE_SEDEX', '40010');
define('FRETE_SEDEX_10', '40215');
define('FRETE_SEDEX_HOJE', '40290');
define('FRETE_E_SEDEX', '81019');
define('FRETE_MALOTE', '44105');
/**
* calcula_frete
*
* @param mixed $servico
* @param mixed $origem CEP da origem
* @param mixed $destino CEP do destino
* @param mixed $peso Peso em Kg
* @access public
* @return array
*/
calcula_frete(FRETE_SEDEX, "30840280", "30840300", "2");

/*$sevico 	= FRETE_SEDEX;
$origem 	= "30840280";
$destino 	= "30840300";
$peso		= "2";*/

function calcula_frete ($servico, $origem, $destino, $peso) {
$url = "http://www.correios.com.br/encomendas/precos/calculo.cfm?Servico=$servico&cepOrigem=$origem&cepDestino=$destino&peso=$peso&resposta=localhost";
$url = parse_url($url);

$timeout = 30;
$fp = fsockopen ($url['host'], 80, $errno, $errstr, $timeout);

if (!$fp) {
return;
echo "$errstr ($errno)<br>\n";
} else {
fputs ($fp, "GET /".$url['path'].($url['query'] ? '?'.$url['query'] : '')." HTTP/1.0\r\nHost: ".$url['host']."\r\n\r\n");
$result = "";
while (!feof($fp)) {
$result .= fgets($fp);
}
fclose ($fp);

preg_match("/localhost\?(.*)/", $result, $matches );

foreach (split("&", $matches[1]) as $key) {
$values = split("=", $key);
$output[$values[0]] = trim($values[1]);
}

return ($output);
}
}

?>