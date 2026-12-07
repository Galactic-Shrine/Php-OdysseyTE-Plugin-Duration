# Php-OdysseyTE-Plugin-Duration

Prototype 0.1.0. PHP 8.4+, Odyssey 0.1.x (Composer constraint to validate with published tags).

Register explicitly in trusted application code:

```php
use GalacticShrine\Odyssey\Duration\DurationPlugin;
DurationPlugin::Register($Environment->Plugins());
$Environment->Plugins()->Configure('duration', ['locale' => 'fr']);
$Environment->Plugins()->Enable('duration');
```

```twig
{% plugins ["duration"] %}{{ start | duration(end, "court", "fr") }}
```

Locales: en, fr, es, it, ja; regional variants use base language; unsupported locales fall back to English. Explicit filter locale overrides plugin setting. No automatic connection to application locale yet. The core class is independent of Odyssey and accepts DateTimeInterface or strict Y-m-d H:i:s strings (PHP default timezone unless explicitly provided). Invalid or reversed dates throw InvalidArgumentException. Elapsed time uses fixed 365-day years, 7-day weeks and 24-hour days, not calendar differences. ISO/iCalendar output uses accumulated hours. Numeric component modes return remainders. No Twig adapter included. Run composer test after installing dependencies.

## Translation formats (0.2.0)

Catalogs use flat string keys compatible with Ender TextManager. JSON is the default; select `json`, `yaml`, `xml` or `xliff` using the plugin setting `translation_format`. Only the selected format is read, including the English fallback. Keep `duration.en` and the desired locales for that format. YAML needs ext-yaml with decode_php, decode_timestamp and decode_binary disabled; XML/XLIFF need ext-dom. No Symfony dependency is added. The standalone formatter now requires `ender/text-manager` for catalogs.

```php
$Environment->Plugins()->Configure('duration', ['locale' => 'fr', 'translation_format' => 'yaml']);
```

The sixth optional argument to `Duration::Format()` selects the catalog format for standalone PHP use. JSON is the canonical catalog; `php` catalogs are no longer supported. The application locale is still not automatically connected.
