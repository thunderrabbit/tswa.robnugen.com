<?php

declare(strict_types=1);

namespace Input;

/**
 * Reads a posted password, which reaches PHP in one of two shapes.
 *
 * DreamHost's firewall refuses some passwords for what they hold (a dollar
 * sign, letters and a parenthesis look like PHP to rule 933180). So
 * wwwroot/js/send-as-hex.js posts each password as the hex of its UTF-8 bytes
 * under "<name>_hex" and leaves "<name>" out. Hex is only 0-9a-f, which
 * matches no rule. It is not encryption; TLS and the hash are unchanged.
 *
 * The field's NAME says which shape arrived, never a marker inside the value:
 * a marker would make some real password decode into another one. When
 * "<name>_hex" is present it is the only field read, and bad hex gives ''
 * rather than falling back to the plain field. A browser without JavaScript
 * posts "<name>" as typed.
 */
final class PasswordField
{
    public static function read(#[\SensitiveParameter] mixed $from, string $name): string
    {
        if (!is_array($from)) {
            return '';
        }

        $hexName = $name . '_hex';
        if (array_key_exists($hexName, $from)) {
            $hex = $from[$hexName];
            if (
                !is_string($hex)
                || $hex === ''
                || strlen($hex) % 2 !== 0
                || !ctype_xdigit($hex)
            ) {
                return '';
            }
            $bytes = hex2bin($hex);
            return $bytes === false ? '' : $bytes;
        }

        $plain = $from[$name] ?? '';
        return is_string($plain) ? $plain : '';
    }
}
