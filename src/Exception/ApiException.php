
<?php

namespace Lotuspay\SDK\Exception;

class ApiException extends \Exception
{
    private string $errorCode;
    private array $errorDetails;

    public function __construct(string $message = "", int $httpStatus = 0, string $errorCode = "UNKNOWN_ERROR", array $errorDetails = [])
    {
        parent::__construct($message, $httpStatus);
        $this->errorCode = $errorCode;
        $this->errorDetails = $errorDetails;
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }
    
    public function getErrorDetails(): array
    {
        return $this->errorDetails;
    }
}
