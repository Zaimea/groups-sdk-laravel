<?php

declare(strict_types=1);

namespace ZWS\Groups\SDK\Support;

trait AccountsTokenChecks
{
    protected function getToken(): ?string
    {
        $source = config('groups_sdk.auth.token_source', 'session');
        $key = config('groups_sdk.auth.session_key', 'zaimea_access_token');

        return match ($source) {
            'session' => session($key),
            'cache' => $this->getTokenFromCache(),
            default => null,
        };
    }
    
    protected function getTokenFromCache(): ?string
    {
        $config = config('groups_sdk.auth.cache');
        $userId = auth()->id();
        
        if (!$userId) {
            return null;
        }

        return cache()->store($config['store'] ?? 'default')
                      ->get(($config['key_prefix'] ?? 'zaimea_token_') . $userId);
    }
}