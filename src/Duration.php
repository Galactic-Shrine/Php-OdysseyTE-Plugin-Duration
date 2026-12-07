<?php declare(strict_types=1);

namespace GalacticShrine\Odyssey\Duration;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use GalacticShrine\Odyssey\Duration\TranslationCatalog;
use InvalidArgumentException;

final class Duration
{
    public static function Format(
        DateTimeInterface|string $Start,
        DateTimeInterface|string $End,
        string $Mode = 'court',
        string $Locale = 'en',
        ?DateTimeZone $Zone = null,
        string $TranslationFormat = 'json'
    ): string|int {
        $Parse = static function (
            DateTimeInterface|string $Value
        ) use ($Zone): DateTimeInterface {
            if ($Value instanceof DateTimeInterface) {
                return $Value;
            }

            $Date = DateTimeImmutable::createFromFormat(
                '!Y-m-d H:i:s',
                $Value,
                $Zone
            );

            if (
                !$Date ||
                $Date->format('Y-m-d H:i:s') !== $Value
            ) {
                throw new InvalidArgumentException(
                    'Expected Y-m-d H:i:s.'
                );
            }

            return $Date;
        };

        $Total = $Parse($End)->getTimestamp()
            - $Parse($Start)->getTimestamp();

        if ($Total < 0) {
            throw new InvalidArgumentException(
                'End precedes start.'
            );
        }

        $Rest = $Total;
        $Parts = [];

        foreach ([
            'Y' => 31536000,
            'W' => 604800,
            'D' => 86400,
            'H' => 3600,
            'M' => 60,
            'S' => 1
        ] as $Key => $Size) {
            $Parts[$Key] = intdiv($Rest, $Size);
            $Rest %= $Size;
        }

        $Labels = TranslationCatalog::Load(
            $Locale,
            $TranslationFormat
        );

        $Text = [];

        foreach ($Parts as $Key => $Count) {
            if ($Count > 0) {
                $Text[] = sprintf(
                    $Labels[
                        'duration.' . $Key
                        . ($Count === 1 ? '.one' : '.other')
                    ],
                    $Count
                );
            }
        }

        $Zero = sprintf(
            $Labels['duration.S.other'],
            0
        );

        return match ($Mode) {
            'court', 'short' => $Text[0] ?? $Zero,

            'etendu', 'long' => $Text
                ? implode(' ', $Text)
                : $Zero,

            'horaire', 'hours' => sprintf(
                '%dh%02d',
                intdiv($Total, 3600),
                intdiv($Total % 3600, 60)
            ),

            'minute', 'minutes' => intdiv($Total, 60),

            'iso8601', 'ical' => sprintf(
                'PT%dH%dM%dS',
                intdiv($Total, 3600),
                intdiv($Total % 3600, 60),
                $Total % 60
            ),

            'Y', 'W', 'D', 'H', 'M', 'S' => $Parts[$Mode],

            default => throw new InvalidArgumentException(
                'Unknown duration mode.'
            ),
        };
    }
}