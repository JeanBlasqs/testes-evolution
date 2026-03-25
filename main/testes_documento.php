<?php

require_once __DIR__ . '/../vendor/autoload.php';

use EvolutionAPI\EvolutionApiClient;

$client = new EvolutionApiClient('http://localhost:8080', '429683C4C977415CAAFCCE10F7D57E11', 'teste');

$numeroCliente = '5511953964241';
$documentUrl = 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf';

$response = $client->message()->sendMedia($numeroCliente, $documentUrl,
    'document',                    // mediatype
    'teste de documento',      // caption
    'dummy.pdf'                 // filename
);