<?php
class UrlRejectedException extends InvalidArgumentException {}

/**
 * @psalm-taint-escape ssrf
 * @psalm-taint-escape file
 * @param string $raw
 * @throws UrlRejectedException
 * @return array{host: mixed|string, ip: mixed, port: int|mixed|string, url: string}
 */
function vet_url(string $raw): array {
    $url = parse_url($raw);
    if ($url === false || empty($url['scheme']) || empty($url['host'])) {
        throw new UrlRejectedException("Invalid URL");
    }

    if (!in_array(strtolower($url['scheme']), ['https', 'http'], true)) {
        throw new UrlRejectedException("Invalid URL Scheme");
    }

    $dests = gethostbynamel($url['host']);
    if ($dests === false) {
        throw new UrlRejectedException("Invalid URL resolution");
    }

    foreach ($dests as $dest) {
        $public = filter_var($dest, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
        if ($public === false) {
            throw new UrlRejectedException("Invalid URL resolution");
        }
    }

    $scheme = $url['scheme'];
    $port = $url['port'] ?? ($scheme == 'https' ? 443 : 80);
    $path = $url['path'] ?? '/';
    $query = isset($url['query']) ? '?' . $url['query'] : '';

    return [
        'host' => $url['host'],
        'ip' => $dests[0],
        'port' => $port,
        'url' => "$scheme://{$url['host']}:$port$path$query",
    ];
}