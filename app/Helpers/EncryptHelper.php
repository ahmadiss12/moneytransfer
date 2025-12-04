<?php

if (!function_exists('encryptId')) {
    /**
     * Encrypt an ID for use in URLs
     *
     * @param int|string $id
     * @return string
     */
    function encryptId($id): string
    {
        return encrypt($id);
    }
}

if (!function_exists('decryptId')) {
    /**
     * Decrypt an ID from URL
     *
     * @param string $encryptedValue
     * @return int|string
     * @throws \Illuminate\Contracts\Encryption\DecryptException
     */
    function decryptId($encryptedValue)
    {
        return decrypt($encryptedValue);
    }
}

