<?php

namespace App\Support;

use InvalidArgumentException;

class ImageUtils
{
    /**
     * Check if a file is an animated webp
     * @param string|resource $source
     * @return bool
     */
    public function isAnAnimatedWebp(mixed $source): bool
    {
        if (is_string($source)) {
            return str_contains(file_get_contents($source), 'ANMF');
        }

        if (is_resource($source)) {
            return str_contains(stream_get_contents($source), 'ANMF');
        }

        throw new InvalidArgumentException('The source parameter must be string or resource.');
    }

}
