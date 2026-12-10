<?php
if (!function_exists('app_base_url')) {
    /**
     * Detect the application's base URL path (e.g. '/siakad' or '')
     * so redirects work both at web root and inside a subfolder.
     */
    function app_base_url()
    {
        $projectRoot = realpath(__DIR__ . '/..');
        $scriptFile = $_SERVER['SCRIPT_FILENAME'] ?? '';
        $scriptReal = $scriptFile !== '' ? realpath($scriptFile) : false;

        if ($projectRoot === false || $scriptReal === false) {
            return '';
        }

        $projectRoot = str_replace('\\', '/', $projectRoot);
        $scriptDir = str_replace('\\', '/', dirname($scriptReal));
        $urlScriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

        if (strpos($scriptDir, $projectRoot) === 0) {
            $subPath = substr($scriptDir, strlen($projectRoot));
            if ($subPath === '') {
                return $urlScriptDir;
            }
            if ($subPath[0] === '/' && substr($urlScriptDir, -strlen($subPath)) === $subPath) {
                return substr($urlScriptDir, 0, -strlen($subPath));
            }
        }

        return '';
    }
}

if (!function_exists('app_url')) {
    /**
     * Build a root-relative URL prefixed with the detected application base path.
     */
    function app_url($path = '/')
    {
        $base = app_base_url();
        $normalized = '/' . ltrim($path, '/');
        return $base . $normalized;
    }
}
