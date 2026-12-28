<?php

declare(strict_types=1);

namespace Erikwang2013\Season\Tests;

use Erikwang2013\Season\CountrySeason;
use Erikwang2013\Season\LocaleData;
use PHPUnit\Framework\TestCase;

class CountrySeasonTest extends TestCase
{
    // ── getSeason ────────────────────────────────────────────────

    public function testGetSeasonNorthernHemisphere(): void
    {
        $this->assertSame('winter', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-01-15')));
        $this->assertSame('winter', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-02-15')));
        $this->assertSame('spring', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-03-15')));
        $this->assertSame('spring', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-04-15')));
        $this->assertSame('spring', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-05-15')));
        $this->assertSame('summer', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-06-15')));
        $this->assertSame('summer', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-07-15')));
        $this->assertSame('summer', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-08-15')));
        $this->assertSame('autumn', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-09-15')));
        $this->assertSame('autumn', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-10-15')));
        $this->assertSame('autumn', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-11-15')));
        $this->assertSame('winter', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-12-15')));
    }

    public function testGetSeasonSouthernHemisphere(): void
    {
        $this->assertSame('summer', CountrySeason::getSeason('AU', new \DateTimeImmutable('2026-01-15')));
        $this->assertSame('summer', CountrySeason::getSeason('AU', new \DateTimeImmutable('2026-02-15')));
        $this->assertSame('autumn', CountrySeason::getSeason('AU', new \DateTimeImmutable('2026-03-15')));
        $this->assertSame('autumn', CountrySeason::getSeason('AU', new \DateTimeImmutable('2026-04-15')));
        $this->assertSame('autumn', CountrySeason::getSeason('AU', new \DateTimeImmutable('2026-05-15')));
        $this->assertSame('winter', CountrySeason::getSeason('AU', new \DateTimeImmutable('2026-06-15')));
        $this->assertSame('winter', CountrySeason::getSeason('AU', new \DateTimeImmutable('2026-07-15')));
        $this->assertSame('winter', CountrySeason::getSeason('AU', new \DateTimeImmutable('2026-08-15')));
        $this->assertSame('spring', CountrySeason::getSeason('AU', new \DateTimeImmutable('2026-09-15')));
        $this->assertSame('spring', CountrySeason::getSeason('AU', new \DateTimeImmutable('2026-10-15')));
        $this->assertSame('spring', CountrySeason::getSeason('AU', new \DateTimeImmutable('2026-11-15')));
        $this->assertSame('summer', CountrySeason::getSeason('AU', new \DateTimeImmutable('2026-12-15')));
    }

    public function testGetSeasonDefaultDate(): void
    {
        $season = CountrySeason::getSeason('CN');
        $this->assertContains($season, ['spring', 'summer', 'autumn', 'winter']);
    }

    public function testGetSeasonCaseInsensitive(): void
    {
        $this->assertSame(
            CountrySeason::getSeason('cn', new \DateTimeImmutable('2026-06-15')),
            CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-06-15'))
        );
        $this->assertSame(
            CountrySeason::getSeason('  us  ', new \DateTimeImmutable('2026-06-15')),
            CountrySeason::getSeason('US', new \DateTimeImmutable('2026-06-15'))
        );
    }

    // ── getSeasonNameZh ─────────────────────────────────────────

    public function testGetSeasonNameZh(): void
    {
        $this->assertSame('夏', CountrySeason::getSeasonNameZh('CN', new \DateTimeImmutable('2026-07-15')));
        $this->assertSame('冬', CountrySeason::getSeasonNameZh('CN', new \DateTimeImmutable('2026-01-15')));
        $this->assertSame('冬', CountrySeason::getSeasonNameZh('AU', new \DateTimeImmutable('2026-07-15')));
    }

    // ── getHemisphere ───────────────────────────────────────────

    public function testGetHemisphere(): void
    {
        $this->assertSame('north', CountrySeason::getHemisphere('CN'));
        $this->assertSame('north', CountrySeason::getHemisphere('US'));
        $this->assertSame('north', CountrySeason::getHemisphere('JP'));
        $this->assertSame('north', CountrySeason::getHemisphere('DE'));
    }

    public function testGetHemisphereSouthern(): void
    {
        $southernCountries = ['AU', 'AR', 'BR', 'NZ', 'ZA', 'CL', 'UY', 'PY', 'PE', 'CD', 'TL', 'AS',
            'ID', 'EC', 'KE', 'CG'];
        foreach ($southernCountries as $code) {
            $this->assertSame('south', CountrySeason::getHemisphere($code), "Failed for $code");
        }
    }

    public function testGetHemisphereNorthernNearEquator(): void
    {
        // Guyana and Suriname are in the northern hemisphere despite being in South America;
        // Kiribati (KI) and US Minor Outlying Islands (UM) are majority-north despite straddling
        // the equator, as are Gabon (GA, Libreville ~0.4°N) and Uganda (UG).
        $northernCountries = ['GY', 'SR', 'VE', 'CO', 'KI', 'UM', 'GA', 'UG', 'GQ', 'ST', 'SO'];
        foreach ($northernCountries as $code) {
            $this->assertSame('north', CountrySeason::getHemisphere($code), "Failed for $code");
        }
    }

    public function testHemisphereCodeCorrections(): void
    {
        // Regression: TL (Timor-Leste) and AS (American Samoa) are southern hemisphere
        $this->assertSame('south', CountrySeason::getHemisphere('TL'));
        $this->assertSame('south', CountrySeason::getHemisphere('AS'));
        // Regression: KI (Kiribati) and UM (US Minor Outlying Islands) are northern hemisphere
        $this->assertSame('north', CountrySeason::getHemisphere('KI'));
        $this->assertSame('north', CountrySeason::getHemisphere('UM'));
        // Regression: 赤道国家按人口多数判定 —— ID/KE/CG/EC 是南半球（首都与人口重心均在赤道以南）
        $this->assertSame('south', CountrySeason::getHemisphere('ID'));  // 雅加达 6.2°S，爪哇岛 1.5 亿人
        $this->assertSame('south', CountrySeason::getHemisphere('KE'));  // 内罗毕 1.3°S，北部干旱人稀
        $this->assertSame('south', CountrySeason::getHemisphere('CG'));  // 布拉柴维尔 4.3°S
        $this->assertSame('south', CountrySeason::getHemisphere('EC'));  // 基多 0.2°S，瓜亚基尔 2.2°S
        // 同一时刻南北半球季节相反
        $this->assertSame('winter', CountrySeason::getSeason('ID', new \DateTimeImmutable('2026-07-15')));
        $this->assertSame('summer', CountrySeason::getSeason('ID', new \DateTimeImmutable('2026-01-15')));
    }

    // ── isValidCode ─────────────────────────────────────────────

    public function testIsValidCode(): void
    {
        $this->assertTrue(CountrySeason::isValidCode('CN'));
        $this->assertTrue(CountrySeason::isValidCode('US'));
        $this->assertTrue(CountrySeason::isValidCode('xx'));
    }

    public function testIsValidCodeInvalid(): void
    {
        $this->assertFalse(CountrySeason::isValidCode(''));
        $this->assertFalse(CountrySeason::isValidCode('C'));
        $this->assertFalse(CountrySeason::isValidCode('CHN'));
        $this->assertFalse(CountrySeason::isValidCode('12'));
        $this->assertFalse(CountrySeason::isValidCode('C1'));
    }

    // ── getCountryFlagEmoji ─────────────────────────────────────

    public function testGetCountryFlagEmoji(): void
    {
        $this->assertSame('🇨🇳', CountrySeason::getCountryFlagEmoji('CN'));
        $this->assertSame('🇺🇸', CountrySeason::getCountryFlagEmoji('US'));
        $this->assertSame('🇯🇵', CountrySeason::getCountryFlagEmoji('JP'));
        $this->assertSame('🇬🇧', CountrySeason::getCountryFlagEmoji('GB'));
        $this->assertSame('🇦🇺', CountrySeason::getCountryFlagEmoji('AU'));
    }

    public function testGetCountryFlagEmojiCaseInsensitive(): void
    {
        $this->assertSame('🇨🇳', CountrySeason::getCountryFlagEmoji('cn'));
        $this->assertSame('🇺🇸', CountrySeason::getCountryFlagEmoji('us'));
    }

    public function testGetCountryFlagEmojiTrimmed(): void
    {
        $this->assertSame('🇨🇳', CountrySeason::getCountryFlagEmoji('  cn  '));
        $this->assertSame('🇺🇸', CountrySeason::getCountryFlagEmoji('  us  '));
    }

    // ── getSeasonNameLocalized ──────────────────────────────────

    public function testGetSeasonNameLocalizedEnglish(): void
    {
        $this->assertSame('Summer', CountrySeason::getSeasonNameLocalized('US', 'en', new \DateTimeImmutable('2026-07-15')));
        $this->assertSame('Winter', CountrySeason::getSeasonNameLocalized('CN', 'en', new \DateTimeImmutable('2026-01-15')));
    }

    public function testGetSeasonNameLocalizedEnUSFall(): void
    {
        $this->assertSame('Fall', CountrySeason::getSeasonNameLocalized('US', 'en_US', new \DateTimeImmutable('2026-10-15')));
    }

    public function testGetSeasonNameLocalizedEnGBAutumn(): void
    {
        $this->assertSame('Autumn', CountrySeason::getSeasonNameLocalized('GB', 'en_GB', new \DateTimeImmutable('2026-10-15')));
    }

    public function testGetSeasonNameLocalizedChinese(): void
    {
        $this->assertSame('夏', CountrySeason::getSeasonNameLocalized('CN', 'zh', new \DateTimeImmutable('2026-07-15')));
        $this->assertSame('冬', CountrySeason::getSeasonNameLocalized('CN', 'zh_CN', new \DateTimeImmutable('2026-01-15')));
    }

    public function testGetSeasonNameLocalizedGerman(): void
    {
        $this->assertSame('Sommer', CountrySeason::getSeasonNameLocalized('DE', 'de', new \DateTimeImmutable('2026-07-15')));
        $this->assertSame('Winter', CountrySeason::getSeasonNameLocalized('DE', 'de_DE', new \DateTimeImmutable('2026-01-15')));
    }

    public function testGetSeasonNameLocalizedHyphenLocale(): void
    {
        $this->assertSame('Fall', CountrySeason::getSeasonNameLocalized('US', 'en-us', new \DateTimeImmutable('2026-10-15')));
    }

    public function testGetSeasonNameLocalizedUppercaseLocale(): void
    {
        $this->assertSame('Fall', CountrySeason::getSeasonNameLocalized('US', 'EN_US', new \DateTimeImmutable('2026-10-15')));
        $this->assertSame('夏', CountrySeason::getSeasonNameLocalized('CN', 'ZH_CN', new \DateTimeImmutable('2026-07-15')));
        $this->assertSame('Fall', CountrySeason::getSeasonNameLocalized('US', 'En-Us', new \DateTimeImmutable('2026-10-15')));
    }

    public function testGetSeasonNameLocalizedFallbackToLanguage(): void
    {
        // zh_TW falls through to zh (same names, no override needed)
        $this->assertSame('夏', CountrySeason::getSeasonNameLocalized('CN', 'zh_TW', new \DateTimeImmutable('2026-07-15')));
    }

    public function testGetSeasonNameLocalizedFallbackToEnglish(): void
    {
        $this->assertSame('Summer', CountrySeason::getSeasonNameLocalized('CN', 'xx_XX', new \DateTimeImmutable('2026-07-15')));
    }

    public function testGetSeasonNameLocalizedEmptyLocale(): void
    {
        $this->assertSame('Summer', CountrySeason::getSeasonNameLocalized('US', '', new \DateTimeImmutable('2026-07-15')));
    }

    public function testGetSeasonNameLocalizedNorwegian(): void
    {
        $autumn = new \DateTimeImmutable('2026-10-15');
        $this->assertSame('høst', CountrySeason::getSeasonNameLocalized('NO', 'no', $autumn));
        $this->assertSame('høst', CountrySeason::getSeasonNameLocalized('NO', 'no_NO', $autumn));
        $this->assertSame('høst', CountrySeason::getSeasonNameLocalized('NO', 'nb', $autumn));
    }

    // ── getSupportedLocales ─────────────────────────────────────

    public function testGetSupportedLocales(): void
    {
        $locales = CountrySeason::getSupportedLocales();
        $this->assertNotEmpty($locales);
        $this->assertContains('en', $locales);
        $this->assertContains('en_us', $locales);
        $this->assertContains('zh', $locales);
        $this->assertContains('ja', $locales);
        $this->assertContains('de', $locales);
        $this->assertContains('no', $locales);
    }

    public function testGetSupportedLocalesCoversAllLocaleDataKeys(): void
    {
        $locales = CountrySeason::getSupportedLocales();
        $keys = array_merge(array_keys(LocaleData::NAMES), array_keys(LocaleData::OVERRIDES));
        foreach ($keys as $key) {
            $this->assertContains($key, $locales, "Missing locale: $key");
        }
        $this->assertCount(count(array_unique($keys)), $locales);
    }

    // ── Exceptions ──────────────────────────────────────────────

    public function testInvalidCodeThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        CountrySeason::getSeason('XXX');
    }

    public function testEmptyCodeThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        CountrySeason::getSeason('');
    }

    public function testWhitespaceOnlyCodeThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        CountrySeason::getSeason('   ');
    }

    public function testNumericCodeThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        CountrySeason::getSeason('12');
    }

    public function testFlagEmojiInvalidCodeThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        CountrySeason::getCountryFlagEmoji('123');
    }

    public function testInvalidCodeExceptionMessageKeepsMultibyteInputValidUtf8(): void
    {
        $short = str_repeat('中', 7); // 21 bytes, 7 characters: byte truncation used to split a char
        try {
            CountrySeason::getSeason($short);
            $this->fail('Expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            $this->assertTrue(\mb_check_encoding($e->getMessage(), 'UTF-8'));
            $this->assertStringEndsWith($short, $e->getMessage());
        }

        $long = str_repeat('中', 21);
        try {
            CountrySeason::getSeason($long);
            $this->fail('Expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            $this->assertTrue(\mb_check_encoding($e->getMessage(), 'UTF-8'));
            $this->assertStringEndsWith(str_repeat('中', 20) . '...', $e->getMessage());
        }
    }

    // ── Edge cases ──────────────────────────────────────────────

    public function testMonthBoundaries(): void
    {
        // Feb 28 → winter (north)
        $this->assertSame('winter', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-02-28')));
        // Mar 1 → spring (north)
        $this->assertSame('spring', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-03-01')));
        // May 31 → spring (north)
        $this->assertSame('spring', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-05-31')));
        // Jun 1 → summer (north)
        $this->assertSame('summer', CountrySeason::getSeason('CN', new \DateTimeImmutable('2026-06-01')));
    }

    public function testGetSeasonEmojiFollowsSeasonAndHemisphere(): void
    {
        $july = new \DateTimeImmutable('2026-07-15');
        $january = new \DateTimeImmutable('2026-01-15');

        $this->assertSame('🌸', CountrySeason::getSeasonEmoji('CN', new \DateTimeImmutable('2026-04-01')));
        $this->assertSame("\u{2600}\u{FE0F}", CountrySeason::getSeasonEmoji('CN', $july));
        $this->assertSame('🍁', CountrySeason::getSeasonEmoji('CN', new \DateTimeImmutable('2026-10-01')));
        $this->assertSame("\u{2744}\u{FE0F}", CountrySeason::getSeasonEmoji('CN', $january));

        // 南半球同一时刻季节相反，所以 Emoji 也跟着相反
        $this->assertSame("\u{2744}\u{FE0F}", CountrySeason::getSeasonEmoji('AU', $july));
        $this->assertSame("\u{2600}\u{FE0F}", CountrySeason::getSeasonEmoji('AU', $january));

        $this->assertSame(
            CountrySeason::getSeasonEmoji('au', $july),
            CountrySeason::getSeasonEmoji('AU', $july),
            '大小写不敏感'
        );
    }

    public function testGetSeasonEmojiRejectsInvalidCode(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        CountrySeason::getSeasonEmoji('XX1');
    }

    public function testGetSupportedLocalesIsStableAcrossCalls(): void
    {
        $this->assertSame(CountrySeason::getSupportedLocales(), CountrySeason::getSupportedLocales());
    }

    public function testAllSouthernCountriesAreValid(): void
    {
        // Every listed southern hemisphere code should pass validation
        $southern = ['AQ', 'AR', 'AS', 'AU', 'BV', 'BO', 'BW', 'BR', 'IO', 'BI', 'CL',
            'CC', 'CK', 'FK', 'FJ', 'TF', 'GS', 'HM', 'LS',
            'MG', 'MW', 'MU', 'YT', 'NR', 'NC', 'NZ', 'NU', 'NF', 'PG',
            'PY', 'PE', 'PN', 'RE', 'RW', 'SH', 'WS', 'SC', 'SB', 'ZA',
            'SZ', 'TL', 'TO', 'TV', 'UY', 'VU', 'WF', 'ZM', 'ZW',
            'CX', 'TK', 'PF', 'CD', 'MZ', 'NA', 'TZ', 'AO', 'KM',
            'ID', 'EC', 'KE', 'CG'];
        foreach ($southern as $code) {
            $this->assertSame('south', CountrySeason::getHemisphere($code), "Failed for $code");
        }
    }

    public function testProtectedHooksResolveThroughLateStaticBinding(): void
    {
        $subclass = new class extends CountrySeason {
            protected static function seasonToNameZh(string $season): string
            {
                return 'custom-zh:' . $season;
            }

            protected static function resolveSeasonNamesForLocale(string $locale): array
            {
                return [
                    CountrySeason::SEASON_SPRING => 'Custom Spring',
                    CountrySeason::SEASON_SUMMER => 'Custom Summer',
                    CountrySeason::SEASON_AUTUMN => 'Custom Autumn',
                    CountrySeason::SEASON_WINTER => 'Custom Winter',
                ];
            }
        };

        $class = $subclass::class;
        $july = new \DateTimeImmutable('2026-07-15');

        $this->assertSame('custom-zh:summer', $class::getSeasonNameZh('CN', $july));
        $this->assertSame('Custom Summer', $class::getSeasonNameLocalized('CN', 'de', $july));
    }
}
