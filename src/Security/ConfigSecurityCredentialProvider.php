<?php

namespace Mattdi\Telebirr\Security;

final class ConfigSecurityCredentialProvider implements SecurityCredentialProvider
{
    public function get(string $initiatorIdentifier): ?string
    {
        return config('telebirr_ussd.initiator.security_credential');
    }
}
