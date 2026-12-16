<?php

namespace App\Exceptions;

use Exception;

class InvalidCertificateException extends Exception
{
    public function __construct(
        string $message = 'Sertifikat tidak valid.',
        int $code = 422
    ) {
        parent::__construct($message, $code);
    }
}
