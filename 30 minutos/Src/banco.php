<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Exibição de banco</title>
	<style>
		body{
			background-color: #2a2aaa;
			color: #ffffff;
		}
	</style>
</head>
<body>
<?php
	$cofrinhos = array();
	$nome = "ração";
	$objetivo = 60;
	function exibir_cofrinho($cofrinho){
			echo("<hr><pre>");
			var_dump($cofrinho);
			echo("</pre>");
			return 0;
	}
	function receber_cofrinho($nome, $objetivo, $cofrinho){
		array_push(
			$cofrinho, 
			$arrayName = array(
				"nome" => $nome,
				"objetivo" => $objetivo
			)
		);
		
		return $cofrinho;

	}
	
	$cofrinhos = receber_cofrinho($nome, $objetivo, $cofrinhos);
	exibir_cofrinho($cofrinhos);
	$nome = "Reserva de emergência";
	$objetivo = 1200;
	$cofrinhos = receber_cofrinho($nome, $objetivo, $cofrinhos);
	exibir_cofrinho($cofrinhos);
	
?>
</body>
</html>