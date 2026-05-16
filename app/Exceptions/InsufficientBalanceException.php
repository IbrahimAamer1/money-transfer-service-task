<?php

namespace App\Exceptions;

use Exception;
class InsufficientBalanceException extends Exception
{
    public function __construct(float $available, float $requested)
    {
        parent::__construct(
            "Insufficient balance. Available: {$available}, Requested: {$requested}"
        );
    }
}
