
<?php

namespace Lotuspay\SDK;

use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Exception\RequestException;
use Lotuspay\SDK\Exception\ApiException;
use Lotuspay\SDK\Resources\Cashin;
use Lotuspay\SDK\Resources\Cashout;
use Lotuspay\SDK\Resources\Sms;
use Lotuspay\SDK\Resources\Transaction;

/**
 * Cliente principal para interagir com a API Lotuspay.
 *
 * @property Cashin $cashin
 * @property Cashout $cashout
 * @property Sms $sms
 * @property Transaction $transaction
 */
class Client
{
    private string $apiKey;
    private string $apiHost;
    private HttpClient $httpClient;

    private array $resources = [];

    public function __construct(string $apiKey, string $apiHost)
    {
        $this->apiKey = $apiKey;
        $this->apiHost = rtrim($apiHost, '/');
        $this->httpClient = new HttpClient([
            'base_uri' => $this->apiHost,
            'headers' => [
                'Lotuspay-Auth' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'timeout' => 15,
        ]);

        $this->registerResources();
    }

    private function registerResources(): void
    {
        $this->resources = [
            'cashin' => new Cashin($this),
            'cashout' => new Cashout($this),
            'sms' => new Sms($this),
            'transaction' => new Transaction($this),
        ];
    }

    public function __get(string $name)
    {
        if (array_key_exists($name, $this->resources)) {
            return $this->resources[$name];
        }

        throw new \InvalidArgumentException("Recurso não encontrado: {$name}");
    }

    public function request(string $method, string $path, array $data = []): array
    {
        $options = [];
        if (!empty($data)) {
            $options['json'] = $data;
        }

        try {
            $response = $this->httpClient->request($method, $path, $options);
            $body = (string)$response->getBody();
            return json_decode($body, true);
        } catch (RequestException $e) {
            $response = $e->getResponse();
            $statusCode = $response ? $response->getStatusCode() : 500;
            $body = $response ? (string)$response->getBody() : null;
            $errorData = $body ? json_decode($body, true) : null;

            $message = $errorData['error']['message'] ?? 'Ocorreu um erro na requisição.';
            $code = $errorData['error']['code'] ?? 'UNKNOWN_ERROR';
            $details = $errorData['error']['details'] ?? [];

            throw new ApiException($message, $statusCode, $code, $details);
        }
    }
}
