<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/testar-envio', function () {
    $filePath = "C:\Users\jeanv\Downloads\PESQUISA.pdf";
    
    if (!file_exists($filePath)) {
        return "Arquivo não encontrado: " . $filePath;
    }
    
    try {
        $response = Http::attach(
            'file', file_get_contents($filePath), 'PESQUISA.pdf'
        )->post('http://localhost:8080/message/sendMedia/teste', [
            'number' => '5511953964241',
            'mediatype' => 'document',
            'apikey' => '429683C4C977415CAAFCCE10F7D57E11'
        ]);
        
        return "Status: " . $response->status() . "<br>Resposta: " . $response->body();
        
    } catch (Exception $e) {
        return "Erro: " . $e->getMessage();
    }
});
