
# Lotuspay PHP SDK

[![Latest Version on Packagist](https://img.shields.io/packagist/v/lotuspay/php-sdk.svg?style=flat-square)](https://packagist.org/packages/lotuspay/php-sdk)
[![Total Downloads](https://img.shields.io/packagist/dt/lotuspay/php-sdk.svg?style=flat-square)](https://packagist.org/packages/lotuspay/php-sdk)

O SDK oficial em PHP para interagir com a API da Lotuspay.

## Requisitos

- PHP >= 7.4
- [Composer](https://getcomposer.org/)

## Instalação

Você pode instalar o SDK via Composer:

```bash
composer require lotuspay/php-sdk
```

## Uso

Primeiro, instancie o cliente com sua chave de API e a URL da API.

```php
<?php
require 'vendor/autoload.php';

use Lotuspay\SDK\Client;
use Lotuspay\SDK\Exception\ApiException;

$lotuspay = new Client('sua_chave_de_api_aqui', 'https://api.lotuspay.me');
```

### Exemplo: Gerar uma cobrança PIX (Cash-in)

```php
try {
    $cashinData = [
        'amount' => 100.50,
        'customer' => [
            'name' => 'Nome Completo do Cliente',
            'email' => 'cliente@email.com',
            'document' => [
                'type' => 'cpf',
                'number' => '12345678900' // Apenas números
            ]
        ],
        'callbackUrl' => 'https://seu-site.com/webhook/lotuspay'
    ];

    $response = $lotuspay->cashin->create($cashinData);

    echo "ID da Transação: " . $response['id'] . "\n";
    echo "QR Code (Copia e Cola): " . $response['qrCode'] . "\n";

} catch (ApiException $e) {
    echo "Erro na API: " . $e->getMessage() . "\n";
    // Para mais detalhes do erro:
    // print_r($e->getErrorDetails());
}
```

### Exemplo: Consultar status de uma transação

```php
try {
    $transactionId = 'abc123def456'; // ID retornado na criação
    $status = $lotuspay->transaction->getStatus($transactionId);

    echo "Status: " . $status['status'] . "\n"; // Ex: "Pending", "Completed", "Failed"

} catch (ApiException $e) {
    echo "Erro na API: " . $e->getMessage() . "\n";
}
```

## Recursos Disponíveis

- `$lotuspay->cashin->create(array $data)`
- `$lotuspay->cashout->create(array $data)`
- `$lotuspay->sms->send(array $data)`
- `$lotuspay->transaction->getStatus(string $publicId)`

Consulte a documentação completa da API para ver todos os parâmetros disponíveis para cada método.
