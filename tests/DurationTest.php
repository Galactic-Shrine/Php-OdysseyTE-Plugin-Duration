<?php declare(strict_types=1);

use GalacticShrine\Odyssey\Duration\Duration;
use PHPUnit\Framework\TestCase;

final class DurationTest extends TestCase
{
    public function testTranslations(): void
    {
        foreach ([
            'en' => '5 days',
            'fr' => '5 jours',
            'es' => '5 días',
            'it' => '5 giorni',
            'ja' => '5日'
        ] as $Locale => $Expected) {
            self::assertSame(
                $Expected,
                Duration::Format(
                    '2026-01-01 00:00:00',
                    '2026-01-06 00:00:00',
                    'court',
                    $Locale,
                    new DateTimeZone('UTC')
                )
            );
        }
    }

    public function testCatalogFormats(): void
    {
        foreach (
            ['json', 'yaml', 'xml', 'xliff'] as $Format
        ) {
            if (
                $Format === 'yaml' &&
                !function_exists('yaml_parse')
            ) {
                continue;
            }

            if (
                in_array($Format, ['xml', 'xliff'], true) &&
                !class_exists(DOMDocument::class)
            ) {
                continue;
            }

            foreach ([
                'en' => '5 days',
                'fr' => '5 jours',
                'es' => '5 días',
                'it' => '5 giorni',
                'ja' => '5日'
            ] as $Locale => $Expected) {
                self::assertSame(
                    $Expected,
                    Duration::Format(
                        '2026-01-01 00:00:00',
                        '2026-01-06 00:00:00',
                        'court',
                        $Locale,
                        new DateTimeZone('UTC'),
                        $Format
                    )
                );
            }
        }
    }

    public function testMinutes(): void
    {
        self::assertSame(
            10080,
            Duration::Format(
                '2026-01-01 00:00:00',
                '2026-01-08 00:00:00',
                'minute',
                'en',
                new DateTimeZone('UTC')
            )
        );
    }
}