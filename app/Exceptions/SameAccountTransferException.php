<?php

namespace App\Exceptions;

use Exception;

/**
 * Thrown when a transfer is attempted between the same account.
 *
 * This is a business rule violation — money cannot be transferred
 * to the same account it originated from. Caught explicitly
 * in the controller to return a descriptive 422 response.
 */
class SameAccountTransferException extends Exception
{
    public function __construct()
    {
        parent::__construct('Source and destination accounts must be different.');
    }
}
