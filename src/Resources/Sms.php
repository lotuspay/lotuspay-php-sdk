
<?php

namespace Lotuspay\SDK\Resources;

use Lotuspay\SDK\Client;
use Lotuspay\SDK\Exception\ApiException;

class Sms
{
    private Client $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    /**
     * Envia uma mensagem SMS em massa.
     *
     * @param array $data Os dados para o envio de SMS.
     * @return array A resposta da API.
     * @throws ApiException Se a requisição falhar.
     */
    public function send(array $data): array
    {
        return $this->client->request('POST', '/api/v1/sms/send', $data);
    }
}
