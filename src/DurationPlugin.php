<?php declare(strict_types=1);

namespace GalacticShrine\Odyssey\Duration;

use GalacticShrine\Odyssey\Duration\Duration;
use GalacticShrine\Odyssey\Plugin\PluginManager;
use GalacticShrine\Odyssey\Plugin\PluginManifest;

final class DurationPlugin
{
    public static function Register(PluginManager $Manager): void {

        $Manager->RegisterManifest(
            Manifest: PluginManifest::FromJson(
                file_get_contents(
                    __DIR__ . '/../plugin.json'
                )
            ),
            Filters: [
                'duration' => static fn ($Start, $End, string $Mode = 'court', ?string $Locale = null): string|int => Duration::Format(
                    $Start,
                    $End,
                    $Mode,
                    $Locale ?? $Manager->Settings('Duration')['locale'],
                    null,
                    $Manager->Settings('Duration')['translation_format']
                ),
            ]
        );
    }
}