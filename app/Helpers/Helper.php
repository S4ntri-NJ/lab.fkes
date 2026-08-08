<?php

if (!function_exists('extractYoutubeId')) {
    function extractYoutubeId($url)
    {
        // Format: youtu.be/ID
        if (str_contains($url, 'youtu.be')) {
            $path = parse_url($url, PHP_URL_PATH);
            return trim($path, '/');
        }

        // Format: youtube.com/watch?v=ID
        if (str_contains($url, 'watch?v=')) {
            parse_str(parse_url($url, PHP_URL_QUERY), $query);
            return $query['v'] ?? null;
        }

        // Format: youtube.com/embed/ID
        if (str_contains($url, 'embed/')) {
            $path = parse_url($url, PHP_URL_PATH);
            $segments = explode('/', $path);
            return end($segments);
        }

        return null;
    }
}