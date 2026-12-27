# AstroEph for PHP

[Guide with examples](https://astroeph.com/docs/php) · [All docs](https://astroeph.com/docs) · [Accuracy](https://astroeph.com/accuracy) · [Hosted API](https://astroeph.com/api)

Positions of the Sun, Moon, planets and asteroids from NASA JPL data, houses,
ayanamshas, rising and setting, eclipses and more. Works offline: the data for
1850–2149 are built in.

PHP 8.2 and later (64-bit) with the extension `ffi`, which comes with PHP.

```php
use AstroEph\{Ayanamsha, Body, Engine, HouseSystem, Place, Time};

$eph = Engine::loadBuiltIn();
$place = new Place(latitudeDeg: 27.7172, longitudeDeg: 85.324);
$t = Time::local(1990, 7, 4, 18, 45, 0, utcOffsetHours: 5.75);

$moon = $eph->position(Body::Moon, $t, sidereal: Ayanamsha::Lahiri);
echo $moon->longitudeDeg, $moon->isRetrograde ? ' R' : '';

$houses = $eph->houses($place, $t, HouseSystem::Placidus);
echo $houses->ascendantDeg;
```

A complete chart is in [`examples/birth-chart.php`](examples/birth-chart.php).

## On a web server

On the command line it works at once. For web requests PHP switches FFI off
unless the code is preloaded. Put one of these in `php.ini` and restart PHP:

```ini
; Recommended: only this package may use FFI.
opcache.preload=/path/to/vendor/astroeph/astroeph/preload.php

; Or: all PHP code may use FFI.
ffi.enable=true
```

If the server already has a preload script (e.g. of Symfony), `require` this
one from it. You need to be able to change `php.ini`: most shared hosting does
not allow it, a VPS or Docker does.

The first request of each PHP process unpacks the data (about 20 ms); later ones
need less than a millisecond.

## Good to know

- Longitudes are tropical unless you give `sidereal`, and seen from the centre
  of the Earth unless you give `place`.
- For birth times use `Time::fromDateTime` with a date in the time zone of the
  birth place, which knows daylight saving time, or `Time::local` with the
  clock's offset from UTC. `Time::utc` starts in 1961. Only seconds may have a
  fraction: 18.75 hours is an error.
- Dates before 15 October 1582 are usually written in the Julian calendar: use
  `Time::calendar` and `toCalendar` for them. All other functions mean the
  Gregorian calendar, in every year.
- Searches that find nothing return `null` or an empty array. Everything else
  that goes wrong throws an `AstroEphException`; `getCode()` is an `ErrorCode`.
- `$eph->prepare($start, $end)` unpacks the data of up to 500 years ahead of time
  (half a second for a century). It is for programs that keep running: every PHP
  process unpacks for itself.
- `allAspects` finds the aspects between several bodies at once, much faster than
  `aspects` pair by pair.
- `Engine::loadFile` opens a larger data file, or a NASA `.bsp` file.

## Build

Needs Rust, and the `astroeph` and `astroeph-c` repositories beside this one:

```sh
tools/build.sh       # the library for this computer
composer install
composer test
```

`src/native.h` and the classes that say so are written by
`tools/update-wrappers.sh` of `astroeph-c`.

## Author and licence

Written by [Laxman Adhikari](https://github.com/prolaxu).

GNU AGPL v3, or a commercial licence for closed-source products:
[`COMMERCIAL.md`](COMMERCIAL.md). Keep [`NOTICE`](NOTICE) with your app.
