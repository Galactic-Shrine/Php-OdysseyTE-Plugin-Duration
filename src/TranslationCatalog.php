<?php declare(strict_types=1);

namespace GalacticShrine\Odyssey\Duration;

use GalacticShrine\Ender\TextManager\Loader\TranslationFileLoader;
use InvalidArgumentException;
use RuntimeException;

final class TranslationCatalog
{
    private static ?TranslationFileLoader $Loader = null;

    /**
     * @return array<string, string>
     */
    public static function Load(
        string $Locale,
        string $Format = 'json'
    ): array {
        $Extension = match (strtolower($Format)) {
            'json' => 'json',
            'yaml', 'yml' => 'yaml',
            'xml' => 'xml',
            'xliff', 'xlf' => 'xlf',

            default => throw new InvalidArgumentException(
                'Unsupported translation format.'
            ),
        };

        $Locale = strtolower(
            explode(
                '-',
                str_replace('_', '-', $Locale)
            )[0]
        );

        if (!preg_match('/\A[a-z]{2,3}\z/D', $Locale)) {
            $Locale = 'en';
        }

        $Base = __DIR__ . '/../Translations/Duration.';

        $Fallback = $Base . 'en.' . $Extension;
        $File = $Base . $Locale . '.' . $Extension;

        $Loader = self::$Loader ??= new TranslationFileLoader();

        $Labels = $Loader->read($Fallback);

        if ($Locale !== 'en' && is_file($File)) {
            $Labels = array_replace(
                $Labels,
                $Loader->read($File)
            );
        }

        foreach (['Y', 'W', 'D', 'H', 'M', 'S'] as $Unit) {
            foreach (['one', 'other'] as $Form) {
                $Key = 'duration.' . $Unit . '.' . $Form;

                if (
                    !isset($Labels[$Key]) ||
                    substr_count($Labels[$Key], '%d') !== 1 ||
                    str_contains(
                        str_replace(
                            ['%d', '%%'],
                            '',
                            $Labels[$Key]
                        ),
                        '%'
                    )
                ) {
                    throw new RuntimeException(
                        'Invalid duration translation: ' . $Key
                    );
                }
            }
        }

        return $Labels;
    }
}