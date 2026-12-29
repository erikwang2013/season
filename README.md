# season

> 官网 / Website: [https://package.erik.xyz/season/](https://package.erik.xyz/season/)

**Language:** [English](README.md) · [简体中文](README.zh-CN.md)

<p align="center"><img src="./docs/mascot.svg" alt="Seasony, the season mascot" width="200" /></p>

**Seasony** is the project mascot: a little globe whose left half is spring and right half is autumn — exactly what this library does, since the same month is a different season in each hemisphere. It ships as an API too (`Mascot::forCountry()`, see below), recolored and captioned for any country’s current season.

PHP library / extension that resolves the current **season** from an **ISO 3166-1 alpha-2** country code. Use it as a plain Composer package, or integrate with **Laravel 7–11**, **ThinkPHP 6 / 8**, **Hyperf 2 / 3**, **Yii 2**, **Yii 3**, and **webman**. Besides English season keys (`spring`, etc.) and Chinese names, it provides **flag emoji**, **localized season names** by **BCP 47** locale, hemisphere detection, and optional date-based calculation.

- **Northern hemisphere:** spring Mar–May, summer Jun–Aug, autumn Sep–Nov, winter Dec / Jan / Feb  
- **Southern hemisphere:** autumn Mar–May, winter Jun–Aug, spring Sep–Nov, summer Dec / Jan / Feb  

## Project structure

```text
season/
├── src/
│   ├── CountrySeason.php      Core: season / hemisphere / flag emoji / localized names (static API)
│   ├── SeasonService.php      Container-friendly service: default country code + core API
│   ├── LocaleData.php         Built-in localized season names (NAMES + OVERRIDES)
│   ├── Mascot.php             Seasony mascot: SVG output, themed by season
│   ├── helpers.php            6 global helpers (season / Chinese / flag / emoji / locale / mascot)
│   ├── bootstrap.php          Native PHP (no Composer) bootstrap: version check + SPL autoload + helpers
│   ├── Install.php            webman plugin install / uninstall
│   ├── Laravel/               CountrySeasonServiceProvider (auto-discovery, publishable config)
│   ├── ThinkPHP/              Service (discovered by the think extension mechanism)
│   ├── Hyperf/                ConfigProvider (container binding, publishable config)
│   ├── Yii2/                  Bootstrap (binds SeasonService in Yii::$container)
│   └── config/plugin/erikwang2013/season/app.php   webman plugin defaults
├── config/country_season.php  default_country_code (shared by Laravel / ThinkPHP / Hyperf / Yii 2)
├── config/params.php, di.php  Yii 3 config-plugin (default param + container binding)
├── docs/                      Mascot and diagrams (mascot / architecture / function / lifecycle .svg)
├── tests/                     PHPUnit suite (framework stubs under tests/Stubs)
└── composer.json              PSR-4 + files autoload, Laravel / ThinkPHP / Hyperf / Yii / webman declarations
```

## Architecture

<img src="./docs/architecture.svg" alt="season architecture" width="880" />

Five layers, top to bottom — consumers (plain PHP / Laravel / ThinkPHP / Hyperf / Yii 2 / Yii 3 / webman) → integrations (framework service providers, the Yii 3 config-plugin files, plus the webman installer) → service layer (`SeasonService` holding the default country code) → core (`CountrySeason` and `helpers.php`) → data (southern-hemisphere table, month-to-season maps, `LocaleData`). Config sources and outputs sit in the right column.

## Feature map

<img src="./docs/function.svg" alt="season feature map" width="880" />

One entry point (country code + optional date), eight pure-function capabilities: season key, Chinese name, flag emoji, localized name, hemisphere, code validation, configured default, and the season-themed mascot.

## Lifecycle

<img src="./docs/lifecycle.svg" alt="season call lifecycle" width="880" />

The seven-step main path of a single `getSeason()` call: input → normalize → two-letter validation (throws `InvalidArgumentException` on failure) → hemisphere lookup (O(1)) → month → month-to-season map → season key, then optionally rendered as Chinese / localized / flag emoji / mascot. Pure in-memory lookups; no IO, no state changes.

## Installation

```bash
composer require erikwang2013/season
```

## Native PHP (no Composer, no framework)

Drop the `src/` directory anywhere in your project (plus `docs/mascot.svg` if you want `country_season_mascot()`) and require the bootstrap file — no Composer, no framework:

```php
require '/path/to/season/src/bootstrap.php';   // version check + SPL autoload + global helpers

echo country_season('CN');        // spring | summer | autumn | winter
echo country_season_zh('AU');     // 春 | 夏 | 秋 | 冬
echo country_season_flag('JP');   // 🇯🇵
echo country_season_emoji('US');  // 🌸 | ☀️ | 🍁 | ❄️
echo country_season_mascot('DE'); // mascot SVG themed for Germany's current season

// classes work too (PSR-4 style autoloading)
new \Erikwang2013\Season\SeasonService('CN');
```

- `bootstrap.php` does three things: check the PHP version (a clear error instead of a syntax error below 8.0), register an `Erikwang2013\Season\*` SPL autoloader, and load `helpers.php`.
- **Requiring it twice is safe** — autoloaders can be registered repeatedly, and `helpers.php` is guarded by `require_once` plus `function_exists`.
- Composer installs do not need it (`autoload files` already loads the helpers); mixing both paths is fine.
- Requirements stay the same: **PHP >= 8.0** and **mbstring** (flag emoji uses `mb_chr`).

## webman plugin

Webman's default `composer.json` hooks (`support\Plugin::install`) publish the plugin config automatically on `composer require erikwang2013/season`. If those hooks are not enabled or were added later, run from your webman project root (with `webman/console` installed):

```bash
php webman plugin:install erikwang2013/season
```

Or manually copy `vendor/erikwang2013/season/src/config/plugin/erikwang2013/season` to `config/plugin/erikwang2013/season` in your project.

## Laravel 7–11

After `composer require`, unless you disable this package’s **package discovery** in `composer.json`, **`Erikwang2013\Season\Laravel\CountrySeasonServiceProvider`** is auto-registered and **`SeasonService`** is bound to the container (default country code comes from merged config).

Optional: publish default config:

```bash
php artisan vendor:publish --tag=country-season-config
```

This creates `config/country_season.php`; `default_country_code` maps to **`COUNTRY_SEASON_DEFAULT`** (default `CN`). Inject `Erikwang2013\Season\SeasonService` in controllers or services.

## ThinkPHP 6 / 8

Composer’s **think extension** discovery registers `Erikwang2013\Season\ThinkPHP\Service` (also runnable via `php think service:discover`), binds **`SeasonService`**, and merges the package `config/country_season.php` into **`country_season`** (app config takes precedence over package defaults). Resolve `Erikwang2013\Season\SeasonService` from the container or use dependency injection.

## Hyperf 2 / 3

**Hyperf ConfigProvider** binds **`SeasonService`** and exposes a publishable config; the default country code is read from **`country_season.default_country_code`**, falling back to the packaged default (**`CN`** or **`COUNTRY_SEASON_DEFAULT`**) when the key is absent.

Optional: publish config:

```bash
php bin/hyperf.php vendor:publish erikwang2013/season
```

After `config/autoload/country_season.php` exists, adjust as needed.

## Yii 2

Yii 2 has no package auto-discovery for regular libraries, so register the bootstrap class in your application config (`config/web.php` / `config/main.php`) — the array form is how you pass the default country code:

```php
'bootstrap' => [
    ['class' => \Erikwang2013\Season\Yii2\Bootstrap::class, 'defaultCountryCode' => 'CN'],
],
```

**`SeasonService`** is then registered in Yii's DI container — `Yii::$container->get(SeasonService::class)`, `Yii::createObject(SeasonService::class)`, and constructor/property injection of `SeasonService` all resolve it.

Leave `defaultCountryCode` out and the class falls back to `params` (same key as the other integrations):

```php
// config/params.php
return [
    // the env-aware version ships at vendor/erikwang2013/season/config/country_season.php
    'country_season' => ['default_country_code' => 'CN'],
];
```

## Yii 3

Nothing to register: `composer.json` ships a **config-plugin** declaration, so `yiisoft/config` merges the package's `config/params.php` and `config/di.php` automatically and **`SeasonService`** is bound in the PSR-11 container (inject it by type, e.g. in a controller constructor).

Override the default country code in your own params:

```php
// config/params.php
return [
    'erikwang2013/season' => ['default_country_code' => 'AU'],
];
```

The merged parameter is **`erikwang2013/season.default_country_code`** (built-in default `CN`, or `COUNTRY_SEASON_DEFAULT`); run `composer yii-config-rebuild` after changing it if your setup caches the merge plan.

## Usage

### 1. Static API (any PHP project)

```php
use Erikwang2013\Season\CountrySeason;

// English keys: spring | summer | autumn | winter
$season = CountrySeason::getSeason('CN');        // e.g. winter
$season = CountrySeason::getSeason('AU');        // Southern hemisphere, e.g. summer

// Chinese: 春 | 夏 | 秋 | 冬
$zh = CountrySeason::getSeasonNameZh('CN');

// Fixed date
$date = new \DateTimeImmutable('2026-06-15');
$season = CountrySeason::getSeason('US', $date);  // summer

// Hemisphere
$hemisphere = CountrySeason::getHemisphere('BR'); // south
$valid = CountrySeason::isValidCode('XX');        // true/false
```

#### Flag emoji (Unicode regional indicators)

```php
$flag = CountrySeason::getCountryFlagEmoji('CN');  // 🇨🇳
$flag = CountrySeason::getCountryFlagEmoji('us');  // case-insensitive → 🇺🇸
```

Invalid or non–two-letter codes throw `InvalidArgumentException` (same as `getSeason`, etc.).

#### Season emoji

Same hemisphere logic, one call for the season emoji (`🌸` spring / `☀️` summer / `🍁` autumn / `❄️` winter) — handy for lists, notifications and status chips:

```php
$emoji = CountrySeason::getSeasonEmoji('CN');   // northern hemisphere, current season
$emoji = CountrySeason::getSeasonEmoji('AU');   // southern hemisphere: opposite season right now
$emoji = CountrySeason::getSeasonEmoji('CN', new \DateTimeImmutable('2026-07-15'));  // ☀️
```

These are the same four emblems the mascot wears (blossom / sun / leaf / snowflake).

#### Localized season names (BCP 47)

`getSeasonNameLocalized` uses the **country code** for the season (including hemisphere) and the **locale** for the label:

```php
// Second argument is locale: zh_CN, en_US, ja, de, fr_FR, etc. (- and _ both OK)
$name = CountrySeason::getSeasonNameLocalized('DE', 'de_DE');   // e.g. Frühling
$name = CountrySeason::getSeasonNameLocalized('US', 'en_US');   // fall (US English)
$name = CountrySeason::getSeasonNameLocalized('GB', 'en_GB');   // autumn (UK English)

// With a specific date
$date = new \DateTimeImmutable('2026-03-01');
CountrySeason::getSeasonNameLocalized('AU', 'en', $date);
```

List built-in locale tags (lowercase + underscore):

```php
$locales = CountrySeason::getSupportedLocales();
```

**Locale resolution:** full tag first (e.g. `zh_CN`), then language only (e.g. `zh`), else fallback to **`en`**.

Built-ins cover common languages (EN/ZH/JA/KO, DE/FR/ES/IT/PT, RU/NL/PL/SV/UK, AR/HI/TH/VI/ID/TR, CS/DA/FI/NO, RO/EL/HE/HU, etc.); see `getSupportedLocales()` for the full set. For unlisted variants, try the language code (e.g. `es`) or map/extend externally.

### 2. Global helpers (when autoloaded)

```php
country_season('JP');       // e.g. spring
country_season_zh('AU');    // Chinese name, e.g. 秋

country_season_flag('FR');  // 🇫🇷
country_season_emoji('JP'); // 🌸 | ☀️ | 🍁 | ❄️
country_season_locale('IT', 'it_IT');  // e.g. Primavera
country_season_locale('KR', 'ko', $date);  // optional date
country_season_mascot('DE');           // mascot SVG (see section 6)
```

### 3. Laravel / ThinkPHP / Hyperf / Yii — `SeasonService`

After integration, container **`SeasonService`** is bound to the framework's config: **`country_season.default_country_code`** (Laravel / ThinkPHP / Hyperf, and Yii 2 `params`), or **`erikwang2013/season.default_country_code`** on Yii 3 — the same value the package's `config/country_season.php` provides. `getSeasonForDefault()` uses that default country.

### 4. webman — `SeasonService` (after plugin install)

Register once (e.g. in `config/bootstrap.php`), then resolve from the container:

```php
use Erikwang2013\Season\SeasonService;
use support\Container;

Container::singleton(SeasonService::class, function () {
    $code = config('plugin.erikwang2013.season.app.default_country_code', 'CN');

    return new SeasonService(\is_string($code) ? $code : 'CN');
});
```

```php
use support\Container;
use Erikwang2013\Season\SeasonService;

/** @var SeasonService $seasonService */
$seasonService = Container::get(SeasonService::class);

$seasonService->getSeason('CN');
$seasonService->getSeasonNameZh('AU');
$seasonService->getCountryFlagEmoji('JP');
$seasonService->getSeasonEmoji('JP');        // ☀️ etc.
$seasonService->getSeasonNameLocalized('FR', 'fr_FR');
$seasonService->getSeasonForDefault();
$seasonService->getMascot();                 // mascot SVG themed by the default country
$seasonService->getHemisphere('NZ');
$seasonService->isValidCode('AU');          // true
$seasonService->getSupportedLocales();       // ['ar', 'cs', 'da', ...]
```

### 5. Configuration (webman)

File: `config/plugin/erikwang2013/season/app.php`

```php
return [
    'enable' => true,
    'default_country_code' => 'CN',  // or env('COUNTRY_SEASON_DEFAULT', 'CN')
];
```

### 6. Mascot — Seasony

`Mascot` reads the packaged `docs/mascot.svg` and substitutes into it, returning an inline SVG string — no JS, no external image, no extra dependency:

```php
use Erikwang2013\Season\Mascot;

echo Mascot::svg();                        // neutral version (the one on top of this README)
echo Mascot::forCountry('CN');             // themed for China's current season
echo Mascot::forCountry('AU');             // southern hemisphere: opposite season right now
echo Mascot::forCountry('AU', new \DateTimeImmutable('2026-07-15'));  // 🇦🇺 冬 · Winter

echo country_season_mascot('JP');          // global helper; null returns the neutral version
```

- Season accents: spring `#3FA96A`, summer `#E8A11C`, autumn `#D8602F`, winter `#3C8FD1` (applied to the sprout and the caption).
- Output is a plain string — drop it into HTML / Blade / Twig / email templates; set a width yourself (e.g. `width="200"`).
- Invalid country codes throw `InvalidArgumentException`, same as every other method.
- Container users (Laravel / ThinkPHP / Hyperf / Yii / webman): `SeasonService::getMascot()` uses the configured default country, falling back to the neutral mascot when none is configured.

## Country codes

- **ISO 3166-1 alpha-2** two-letter codes (e.g. CN, US, JP, AU).
- Southern countries and territories are mapped (AU, AR, NZ, BR, CL, …); everything else is treated as northern hemisphere.
- **Equator-straddling countries are decided by where the population majority lives**, not by land area: Indonesia (Jakarta 6.2°S, Java holds 150M), Kenya (Nairobi 1.3°S; the arid north is sparsely populated), Congo-Brazzaville (Brazzaville 4.3°S) and Ecuador (Quito 0.2°S) count as southern; Gabon (Libreville 0.4°N), Uganda, Equatorial Guinea, São Tomé and Príncipe, Somalia and Kiribati (Tarawa 1.3°N) stay northern.
- The rule and its regression tests live in `tests/CountrySeasonTest.php`; adding or removing a country is one key/value pair in `SOUTH_HEMISPHERE_CODES`.

## API summary

| Method / function | Description |
|-------------------|-------------|
| `CountrySeason::getSeason` / `country_season` | English season key |
| `CountrySeason::getSeasonNameZh` / `country_season_zh` | Chinese season name |
| `CountrySeason::getCountryFlagEmoji` / `country_season_flag` | Flag emoji |
| `CountrySeason::getSeasonEmoji` / `country_season_emoji` | Season emoji (🌸☀️🍁❄️) |
| `CountrySeason::getSeasonNameLocalized` / `country_season_locale` | Localized name |
| `CountrySeason::getSupportedLocales` | Built-in locales |
| `CountrySeason::getHemisphere` | north / south |
| `SeasonService::getSeasonForDefault` | Uses configured default country |
| `SeasonService::getMascot` | Mascot SVG themed by the default country |
| `SeasonService::isValidCode` | Check code format |
| `SeasonService::getSupportedLocales` | Built-in locales |
| `Mascot::svg` / `Mascot::forCountry` / `country_season_mascot` | Mascot SVG (optionally season-themed) |

### Exceptions and validation

- Country code must be **two letters A–Z** (case-insensitive); otherwise **`InvalidArgumentException`** from `getSeason`, `getCountryFlagEmoji`, etc.
- `isValidCode()` only checks **format**; it does **not** validate real ISO country codes.

### Extending CountrySeason

`resolveSeasonNamesForLocale()` and `seasonToNameZh()` are `protected static` — subclass `CountrySeason` to add or customize locale data without forking.

### `setDefaultCountryCode()` validates eagerly

`SeasonService::setDefaultCountryCode()` now throws `InvalidArgumentException` immediately on an invalid code, instead of deferring the error to the next `getSeasonForDefault()` call.

## Testing

```bash
composer test       # PHPUnit (117 tests / 592 assertions; coverage reports are CI-only; add -- --no-coverage locally)
composer analyse    # PHPStan (static analysis)
```

CI runs the suite on PHP 8.0–8.6; PHP 8.5 and 8.6 are verified compatible.

## Requirements

- PHP >= 8.0 (CI-tested on PHP 8.0–8.6)
- **mbstring** extension (flag emoji uses `mb_chr`)
- No Composer needed — `require src/bootstrap.php` (see "Native PHP" above)
- Optional: `workerman/webman-framework`, `illuminate/support`, `topthink/framework`, `hyperf/framework`, `yiisoft/yii2`, `yiisoft/config`

## 开源不易，欢迎支持 / Support This Project

| WeChat Pay | Alipay |
|:---:|:---:|
| <img src="./docs/weixinpay.png" alt="WeChat Pay" width="130" height="130" /> | <img src="./docs/alipay.png" alt="Alipay" width="130" height="130" /> |

---

## License

MIT

<!-- pet-expressions:start -->
## 项目宠物表情形态 · Seasony 季灵

<table align="center">
<tr><td align="center"><img src="docs/pet-expressions/smile.svg" width="88" alt="笑"><br><b>笑</b><br><code>:emoji-smile:</code></td><td align="center"><img src="docs/pet-expressions/joy.svg" width="88" alt="欢乐"><br><b>欢乐</b><br><code>:emoji-joy:</code></td><td align="center"><img src="docs/pet-expressions/cry.svg" width="88" alt="哭"><br><b>哭</b><br><code>:emoji-cry:</code></td><td align="center"><img src="docs/pet-expressions/depressed.svg" width="88" alt="沮丧"><br><b>沮丧</b><br><code>:emoji-depressed:</code></td><td align="center"><img src="docs/pet-expressions/terrified.svg" width="88" alt="惊恐"><br><b>惊恐</b><br><code>:emoji-terrified:</code></td><td align="center"><img src="docs/pet-expressions/angry.svg" width="88" alt="愤怒"><br><b>愤怒</b><br><code>:emoji-angry:</code></td></tr>
<tr><td align="center"><img src="docs/pet-expressions/coquettish.svg" width="88" alt="撒娇"><br><b>撒娇</b><br><code>:emoji-coquettish:</code></td><td align="center"><img src="docs/pet-expressions/cute.svg" width="88" alt="卖萌"><br><b>卖萌</b><br><code>:emoji-cute:</code></td><td align="center"><img src="docs/pet-expressions/pleasing.svg" width="88" alt="讨好"><br><b>讨好</b><br><code>:emoji-pleasing:</code></td><td align="center"><img src="docs/pet-expressions/knocking.svg" width="88" alt="敲打"><br><b>敲打</b><br><code>:emoji-knocking:</code></td><td align="center"><img src="docs/pet-expressions/facepalm.svg" width="88" alt="捂脸"><br><b>捂脸</b><br><code>:emoji-facepalm:</code></td><td align="center"><img src="docs/pet-expressions/tongue.svg" width="88" alt="吐舌头"><br><b>吐舌头</b><br><code>:emoji-tongue:</code></td></tr>
</table>

> 12 种彩色动态形态：笑 / 欢乐 / 哭 / 沮丧 / 惊恐 / 愤怒 / 撒娇 / 卖萌 / 讨好 / 敲打 / 捂脸 / 吐舌头。每个 SVG 自带表情、情绪特效与整体动效，并遵循 `prefers-reduced-motion`。
<!-- pet-expressions:end -->

<!-- assets-license:start -->
## 视觉资产授权 / Visual Assets License

本项目的项目宠物、图片、图标、表情（包括 `docs/pet-expressions/` 等目录下的
SVG / PNG）**不是开源资产**，版权归作者所有。未经书面许可不得复制、修改、再分发或
用于商业用途；商业使用需取得商业授权，联系 **erik@erik.xyz**。详见
[ASSETS-LICENSE.md](ASSETS-LICENSE.md)。

> 代码部分仍遵循仓库原有 `LICENSE`；第三方素材（如明确标注的 Go Gopher 等）仍遵循其原许可证。
<!-- assets-license:end -->

