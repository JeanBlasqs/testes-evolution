<?php

require_once __DIR__ . '/../vendor/autoload.php';

use EvolutionAPI\EvolutionAPIClient;

$client = new EvolutionAPIClient('http://localhost:8080', '429683C4C977415CAAFCCE10F7D57E11', 'teste');

$numeroCliente = '5511953964241';
$mensagem = 'Olá! Teste ';

$response = $client->message()->sendText($numeroCliente, $mensagem);

