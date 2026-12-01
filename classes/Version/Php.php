<?php

declare(strict_types=1);

namespace Version;

/**
 * The oldest PHP this site runs on.
 *
 * PHP 8.6 made sessions strict, HttpOnly and SameSite=Lax by default, and
 * the template was reviewed against that behaviour. On an older PHP the
 * site answers 503 instead of serving pages nobody checked there: a domain
 * switched back in the panel, a new server and a restored backup alike.
 */
final class Php
{
    public const int FLOOR_ID = 80600;
    public const string FLOOR = '8.6';

    public static function meetsFloor(int $version_id = PHP_VERSION_ID): bool
    {
        return $version_id >= self::FLOOR_ID;
    }

    /**
     * Stop the request with a 503 unless this PHP meets the floor.
     *
     * The log gets the running version; the visitor gets only the floor.
     */
    public static function requireFloor(): void
    {
        if (self::meetsFloor()) {
            return;
        }

        error_log('This site needs PHP ' . self::FLOOR . ' or later; running ' . PHP_VERSION);
        http_response_code(503);
        echo '<h1>Site unavailable</h1><p>This site needs PHP ' . self::FLOOR . ' or later.</p>';
        exit;
    }
}
