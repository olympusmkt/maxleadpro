<?php

namespace App\Helpers;

class SpintaxHelper
{
    /**
     * Process a spintax formatted string (e.g., "{Hello|Hi|Hey} there!")
     * and return a random variation.
     *
     * @param string $text
     * @return string
     */
    public static function process(string $text): string
    {
        return preg_replace_callback(
            '/\{(((?>[^\{\}]+)|(?R))*)\}/x',
            function ($matches) {
                // Split the matches into an array by the pipe character
                $parts = explode('|', $matches[1]);
                // Pick a random part
                $randomPart = $parts[array_rand($parts)];
                // Recursively process the chosen part
                return self::process($randomPart);
            },
            $text
        );
    }
}
