<?php

class InvalidUrlResponseException extends InvalidArgumentException {}

const ALLOWED_IMAGE_TYPES = ['image/png', 'image/jpeg', 'image/gif', 'image/webp'];

function getImageType(string $data): ?string {
    $mime = (new finfo(FILEINFO_MIME_TYPE))->buffer($data);
    return in_array($mime, ALLOWED_IMAGE_TYPES, true) ? $mime : null;
}

/**
 * This only exists to mark the the echo as safe as we have validated that
 * it is of a valid image type.
 * 
 * @psalm-taint-escape html
 * @psalm-taint-escape has_quotes
 * @throws InvalidUrlResponseException
 */
function returnSafeImage(string $data): string {
    if (getImageType($data) == null) {
        throw new InvalidUrlResponseException();
    }

    return $data;
}


