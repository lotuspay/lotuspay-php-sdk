
<?php

namespace Lotuspay\SDK\Resources;

use Lotuspay\SDK\Client;
use Lotuspay\SDK\Exception\ApiException;

class Cashin
{
    private Client $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    /**
     * Cria uma nova cobrança PIX (cash-in).
     *
     * @param array $data Os dados para a criação da cobrança.
     * @return array A resposta da API.
     * @throws ApiException Se a requisição falhar.
     */
    public function create(array $data): array
    {
        return $this->client->request('POST', '/api/v1/cashin', $data);
    }
}
