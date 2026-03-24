<?php

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('app_base_path')) {
    function app_base_path(): string
    {
        static $basePath = null;
        if ($basePath !== null) {
            return $basePath;
        }

        $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        $dir = str_replace('\\', '/', dirname($scriptName));
        $dir = rtrim($dir, '/');

        if ($dir === '' || $dir === '.' || $dir === '\\') {
            $basePath = '';
            return $basePath;
        }

        $basePath = $dir;
        return $basePath;
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $basePath = app_base_path();
        $cleanPath = trim($path);

        if ($cleanPath === '' || $cleanPath === '/') {
            return $basePath === '' ? '/' : $basePath . '/';
        }

        $cleanPath = '/' . ltrim($cleanPath, '/');
        return ($basePath === '' ? '' : $basePath) . $cleanPath;
    }
}

if (!function_exists('normalize_external_url')) {
    function normalize_external_url(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url($url);
        $scheme = strtolower($parts['scheme'] ?? '');
        if (!in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        return $url;
    }
}

if (!function_exists('normalize_whatsapp_number')) {
    function normalize_whatsapp_number(?string $number): string
    {
        $digits = preg_replace('/\D+/', '', (string) $number);
        return is_string($digits) ? substr($digits, 0, 15) : '';
    }
}
