<?php

if (!function_exists('detectSqlInjection')) {
    /**
     * Detect potential SQL injection attempts in user input
     *
     * @param string $value
     * @return bool
     */
    function detectSqlInjection(string $value): bool
    {
        // Common SQL injection patterns
        $patterns = [
            '/(\b(select|union|insert|update|delete|drop|create|alter|exec|execute)\b)/i',
            '/(--|#|\/\*|\*\/|;)/',
            '/(\bor\b|\band\b)\s+\d+\s*=\s*\d+/i',
            '/(\bor\b|\band\b)\s+[\'"]?\d+[\'"]?\s*=\s*[\'"]?\d+/i',
            '/(\bunion\b.*\bselect\b)/i',
            '/(\bexec\b|\bexecute\b)/i',
            '/(\bxp_\w+\b)/i',
            '/(\bwaitfor\b.*\bdelay\b)/i',
            '/(\bchar\s*\(|\bchr\s*\()/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $value)) {
                return true;
            }
        }

        return false;
    }
}

if (!function_exists('sanitizeInput')) {
    /**
     * Sanitize user input for text fields
     *
     * @param string|null $value
     * @return string|null
     */
    function sanitizeInput(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        // Remove HTML tags
        $value = strip_tags($value);
        
        // Trim whitespace
        $value = trim($value);
        
        return $value === '' ? null : $value;
    }
}

