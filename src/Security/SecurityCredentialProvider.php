<?php

namespace Mattdi\Telebirr\Security;

interface SecurityCredentialProvider
{
    public function get(string $initiatorIdentifier): ?string;
}
