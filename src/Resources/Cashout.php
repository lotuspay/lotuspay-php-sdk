
<?php

namespace Lotuspay\SDK\Resources;

use Lotuspay\SDK\Client;
use Lotuspay\SDK\Exception\ApiException;

class Cashout
{
    private Client $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    /**
     * Solicita um saque (cash-out) para uma chave PIX.
     *
     * @param array $data Os dados para a solicitação de saque.
     * @return array A resposta da API.
     * @throws ApiException Se a requisição falhar.
     */
    public function create(array $data): array
    {
        return $this->client->request('POST', '/api/v1/cashout', $data);
    }
}
