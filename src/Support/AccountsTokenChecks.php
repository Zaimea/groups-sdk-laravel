<?php

declare(strict_types=1);

namespace ZWS\Groups\SDK\Support;

trait AccountsTokenChecks
{
    /**
     * Retrieve the token from the configured source (session or cache).
     *
     * @return string|null
     */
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

    /**
     * Retrieve the token from cache based on the configured user ID.
     *
     * @return string|null
     */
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

    /**
     * Store the token in the configured source (session or cache).
     *
     * @param string $token
     * @param int|null $userId Required only for cache (if it cannot be determined automatically)
     * @return void
     */
    protected function setToken(string $token, ?int $userId = null): void
    {
        $source = config('groups_sdk.auth.token_source', 'session');
        $key = config('groups_sdk.auth.session_key', 'zaimea_access_token');

        if ($source === 'session') {
            session()->put($key, $token);
            return;
        }

        if ($source === 'cache') {
            $config = config('groups_sdk.auth.cache');
            $userId = $userId ?? auth()->id();
            if (!$userId) {
                throw new \RuntimeException('Unable to determine user ID for cache storage.');
            }
            $cacheKey = ($config['key_prefix'] ?? 'zaimea_token_') . $userId;
            cache()->store($config['store'] ?? 'default')->put($cacheKey, $token, 3600); // TTL for 1 hour 
        }
    }

    /**
     * Remove the token from the configured source (session or cache).
     *
     * @param int|null $userId Required only for cache (if it cannot be determined automatically)
     * @return void
     */
    protected function clearToken(?int $userId = null): void
    {
        $source = config('groups_sdk.auth.token_source', 'session');
        $key = config('groups_sdk.auth.session_key', 'zaimea_access_token');

        if ($source === 'session') {
            session()->forget($key);
            return;
        }

        if ($source === 'cache') {
            $config = config('groups_sdk.auth.cache');
            $userId = $userId ?? auth()->id();
            if ($userId) {
                $cacheKey = ($config['key_prefix'] ?? 'zaimea_token_') . $userId;
                cache()->store($config['store'] ?? 'default')->forget($cacheKey);
            }
        }
    }

    /**
     * Check if the token exists.
     */
    protected function hasToken(): bool
    {
        return !empty($this->getToken());
    }
}