<?php
class UrlRejectedException extends InvalidArgumentException {}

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

    return [$url['host'], $dests[0]];
}