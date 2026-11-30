<?php

namespace App\Exceptions;

use Exception;

class InvalidStatusTransitionException extends Exception
{
    public function __construct(
        string $fromStatus,
        string $toStatus,
        string $message = ""
    ) {
        $msg = $message ?: "Invalid status transition from '{$fromStatus}' to '{$toStatus}'.";
        parent::__construct($msg, 422);
    }
}

