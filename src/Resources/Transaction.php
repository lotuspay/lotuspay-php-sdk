
<?php

namespace Lotuspay\SDK\Resources;

use Lotuspay\SDK\Client;
use Lotuspay\SDK\Exception\ApiException;

class Transaction
{
    private Client $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    /**
     * Consulta o status de uma transação específica.
     *
     * @param string $publicId O ID público da transação.
     * @return array A resposta da API com o status.
     * @throws ApiException Se a requisição falhar.
     */
    public function getStatus(string $publicId): array
    {
        return $this->client->request('GET', '/api/v1/transactions/' . $publicId);
    }
}
