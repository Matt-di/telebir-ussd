<?php

namespace Mattdi\Telebirr\Exceptions;

class TelebirrResponseException extends TelebirrException
{
    public function __construct(
        string $message,
        public readonly ?string $codeValue = null,
        public readonly ?string $description = null,
    ) {
        parent::__construct($message);
    }
}
