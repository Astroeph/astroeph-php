<?php

/**
 * The same checks as for the other packages; `reference.json` holds results taken directly from
 * the Rust library. Needs nothing but PHP: `php tests/run.php`.
 */

declare(strict_types=1);

use AstroEph\AstroEph;
use AstroEph\AstroEphException;
use AstroEph\Ayanamsha;
use AstroEph\Body;
use AstroEph\Calendar;
use AstroEph\Correction;
use AstroEph\CustomAyanamsha;
use AstroEph\EclipseKind;
use AstroEph\Elements;
use AstroEph\Engine;
use AstroEph\ErrorCode;
use AstroEph\Frame;
use AstroEph\HouseSystem;
use AstroEph\MoonPhaseKind;
use AstroEph\Place;
use AstroEph\Refraction;
use AstroEph\RiseSetKind;
use AstroEph\RiseSetOptions;
use AstroEph\Time;
use AstroEph\TimeScale;
use AstroEph\Twilight;

error_reporting(-1);
set_error_handler(static function (int $level, string $message, string $file, int $line): never {
    throw new ErrorException($message, 0, $level, $file, $line);
});
spl_autoload_register(static function (string $class): void {
    require __DIR__ . '/../src/' . substr($class, strlen('AstroEph\\')) . '.php';
});

/** Degrees, AU or days: far below anything visible, above rounding. */
const CLOSE = 1e-9;

$checks = 0;

function ok(bool $condition, string $what): void
{
    global $checks;
    $checks++;
    if (!$condition) {
        throw new Exception("failed: $what");
    }
}

function near(float $got, float $want, string $what, float $tolerance = CLOSE): void
{
    $full = abs($want) > 180 && abs($got - $want) > 180 ? 360 : 0;
    $d = abs(abs($got - $want) - $full);
    ok($d <= $tolerance * max(1, abs($want) / 1000), "$what: $got is not $want");
}

function throws(int $code, callable $run): void
{
    try {
        $run();
    } catch (AstroEphException $e) {
        ok($e->getCode() === $code && $e->getMessage() !== '', "error {$e->getCode()} is not $code");
        return;
    }
    ok(false, "no error $code");
}

function copy_folder(string $from, string $to): void
{
    mkdir($to, recursive: true);
    foreach (array_diff((array) scandir($from), ['.', '..']) as $name) {
        is_dir("$from/$name") ? copy_folder("$from/$name", "$to/$name") : copy("$from/$name", "$to/$name");
    }
}

function remove(string $path): void
{
    if (is_dir($path)) {
        foreach (array_diff((array) scandir($path), ['.', '..']) as $name) {
            remove("$path/$name");
        }
        rmdir($path);
    } else {
        unlink($path);
    }
}

$reference = json_decode(
    (string) file_get_contents(__DIR__ . '/reference.json'),
    true,
    flags: JSON_THROW_ON_ERROR,
);
$eph = Engine::loadBuiltIn();
$kathmandu = new Place(27.7172, 85.324, 1400);
$lahiri = Ayanamsha::Lahiri;
$tests = [];

foreach ($reference['charts'] as $chart) {
    $tests["chart {$chart['date'][0]}"] = static function () use ($chart, $eph, $lahiri): void {
        [$year, $month, $day, $hour, $minute, $second] = $chart['date'];
        $t = Time::local($year, $month, $day, $hour, $minute, $second, $chart['zone']);
        ok([$t->jd1, $t->jd2] == $chart['time'], 'time');
        $back = $t->toLocal($chart['zone']);
        ok(
            [$back->year, $back->month, $back->day, $back->hour, $back->minute]
                === [$year, $month, $day, $hour, $minute],
            'date',
        );
        near($back->second, $second, 'second', 2e-5);

        $deltaT = $eph->deltaT($t);
        near($deltaT->seconds, $chart['deltaT'][0], 'Delta T');
        near($deltaT->uncertaintyS, $chart['deltaT'][1], 'its uncertainty');

        $place = new Place(...$chart['place']);
        $views = [[$chart['tropical'], []], [$chart['lahiriFromPlace'], [$place, $lahiri]]];
        foreach ($views as [$want, $view]) {
            $all = $eph->positions($chart['bodies'], $t, ...$view);
            foreach ($all as $i => $p) {
                $got = [
                    $p->longitudeDeg,
                    $p->latitudeDeg,
                    $p->distanceAu,
                    $p->longitudeSpeedDegDay,
                    $p->rightAscensionDeg,
                    $p->declinationDeg,
                ];
                foreach ($got as $k => $x) {
                    // Speeds are differences over two minutes: less exact.
                    $tolerance = $k === 3 ? 1e-7 : CLOSE;
                    near($x, $want[$i][$k], "{$chart['bodies'][$i]}/$k", $tolerance);
                }
                ok($p->isRetrograde === ($p->longitudeSpeedDegDay < 0), 'retrograde');
            }
            ok($eph->position($chart['bodies'][4], $t, ...$view) == $all[4], 'one by one');
        }
        foreach ($chart['lahiriHouses'] as $row) {
            $system = HouseSystem::from((int) array_shift($row));
            $h = $eph->houses($place, $t, $system, $lahiri);
            foreach ([...$h->cuspsDeg, $h->ascendantDeg, $h->mcDeg, $h->vertexDeg] as $k => $x) {
                near($x, $row[$k], "$system->name $k", 1e-8);
            }
        }
        ok(count($chart['ayanamshas']) === count(Ayanamsha::cases()), 'all ayanamshas');
        foreach ($chart['ayanamshas'] as [$code, $want]) {
            $a = Ayanamsha::from((int) $code);
            near(AstroEph::ayanamsha($a, $t)->trueDeg, $want, $a->name);
        }
        $rise = $eph->nextRiseSet(Body::Sun, $place, $t, RiseSetKind::Rise);
        near($rise->time->daysSince(new Time(...$chart['sunrise'])), 0, 'sunrise', 2e-8);
        $mars = $eph->observe(
            Body::Mars,
            $t,
            Body::Sun,
            Correction::None,
            Frame::EclipticJ2000,
        );
        foreach ($mars->positionKm as $k => $x) {
            near($x, $chart['marsFromSun'][$k], 'Mars from the Sun', 1e-6);
        }
    };
}

$tests['events of 2026 and 2027'] = static function () use (
    $eph,
    $kathmandu,
    $lahiri,
    $reference,
): void {
    [$a, $b] = [Time::utc(2026), Time::utc(2028)];
    $found = [
        'moonPhases' => array_map(
            static fn ($e) => [$e->at, $e->phase->value],
            $eph->moonPhases($a, $b),
        ),
        'seasons' => array_map(
            static fn ($e) => [$e->at, $e->season->value],
            $eph->seasons($a, $b),
        ),
        'mercuryStations' => array_map(
            static fn ($e) => [$e->at, $e->longitudeDeg, $e->isTurningRetrograde],
            $eph->stations(Body::Mercury, $a, $b, $lahiri),
        ),
        'marsIngresses' => array_map(
            static fn ($e) => [$e->at, $e->division, $e->isDirect],
            $eph->ingresses(Body::Mars, $a, $b, sidereal: $lahiri),
        ),
        'solarEclipses' => array_map(
            static fn ($e) => [
                $e->greatest,
                $e->gamma,
                $e->magnitude,
                $e->saros,
                $e->centralLine !== null,
            ],
            $eph->solarEclipses($a, $b),
        ),
        'solarEclipsesAtKathmandu' => array_map(
            static fn ($e) => [$e->maximum, $e->magnitude, $e->sunAltitudeDeg],
            $eph->solarEclipsesAt($kathmandu, $a, $b),
        ),
        'lunarEclipsesAtKathmandu' => array_map(
            static fn ($e) => [
                $e->eclipse->greatest,
                $e->eclipse->umbralMagnitude,
                $e->moonAltitudeDeg,
                $e->isVisible,
            ],
            $eph->lunarEclipsesAt($kathmandu, $a, $b),
        ),
    ];
    foreach ($reference['events'] as $name => $rows) {
        ok(count($found[$name]) === count($rows), $name);
        foreach ($found[$name] as $i => $values) {
            $at = array_shift($values);
            $want = array_splice($rows[$i], 2);
            // A millisecond; other values change by at most 1e-5 in that time.
            near($at->time->daysSince(new Time(...$rows[$i])), 0, $name, 2e-8);
            foreach ($values as $k => $x) {
                near((float) $x, $want[$k], "$name $i/$k", 1e-5);
            }
        }
    }
    $total = $eph->solarEclipses($a, $b)[1];
    ok($total->kind === EclipseKind::Total, 'total eclipse');
    ok($eph->solarEclipseCenter($total->greatest->time)->isTotal, 'total in the middle');
    ok($eph->solarEclipseCenter($a) === null, 'no shadow');
    $limits = $eph->solarEclipseLimits($total->greatest->time);
    ok($limits->isTotal, 'total between the limits');
    ok($limits->north->longitudeDeg > $limits->south->longitudeDeg, 'limits');
    ok($eph->solarEclipseLimits($a) === null, 'no limits');
};

$tests['transits and constellations'] = static function () use ($eph, $kathmandu): void {
    $a = Time::utc(2032);
    $b = Time::utc(2033);
    $found = $eph->transits(Body::Mercury, $a, $b);
    ok(count($found) === 1 && abs($found[0]->separationArcsec - 572.1) < 0.1, 'transit');
    ok($found[0]->interior !== null, 'whole planet on the Sun');
    $here = $eph->transitsAt(Body::Mercury, $kathmandu, $a, $b)[0];
    ok($here->isVisible && $here->sunAltitudeBeginDeg > $here->sunAltitudeEndDeg, 'local');
    ok($eph->transits(Body::Venus, $a, $b) === [], 'no transit of Venus');
    $t = Time::utc(2026, 12, 10);
    ok($eph->constellation(Body::Sun, $t)->name === 'Ophiuchus', 'Sun in Ophiuchus');
    ok(strlen($eph->constellation(Body::Moon, $t, $kathmandu)->abbreviation) === 3, 'Moon');
    ok(AstroEph::findConstellation(213.915, 19.182)->name === 'Boötes', 'Arcturus');
};

$tests['time'] = static function (): void {
    $dates = ['2026-12-17 14:15:15.250125 Asia/Kathmandu', '1900-01-01 06:00 UTC'];
    foreach ([...$dates, '1950-05-05 23:59:59.999999 America/New_York'] as $text) {
        $date = new DateTimeImmutable($text);
        ok(Time::fromDateTime($date)->toDateTime() == $date, $text);
    }
    ok(Time::utc(2026)->addDays(1)->toUtc()->day === 2, 'next day');
    ok(Time::calendar(1500, 2, 29)->jd1 > 0, 'Julian calendar');
    $j2000 = Time::julianDate(2451545, scale: TimeScale::Tt);
    near($j2000->toJulianDate(TimeScale::Tt), 2451545, 'J2000');
    ok(abs(Time::now()->daysSince(Time::utc(2026))) < 36525, 'now');
    throws(ErrorCode::InvalidDate, static fn () => Time::utc(2026, 2, 30));
};

$tests['stars and own ayanamshas'] = static function () use (
    $eph,
    $kathmandu,
    $lahiri,
    $reference,
): void {
    $t = Time::utc(2026);
    $spica = AstroEph::findStar('Chitra');
    ok($spica->name === 'Spica', 'Spica');
    ok(AstroEph::findStar('nothing') === null, 'no star');
    ok(count(AstroEph::namedStars()) === 1935, 'all stars');
    ok(AstroEph::findStar('61 Cyg')?->bayer === '61 Cyg', 'a star without a name');
    $p = $eph->starPosition($spica->star, $t, sidereal: $lahiri);
    near($p->longitudeDeg, $reference['spicaLahiri'], 'place of Spica');
    $own = [
        [Ayanamsha::TrueChitra, CustomAyanamsha::star($spica->star, 180)],
        [Ayanamsha::SuryaSiddhantaChitra, CustomAyanamsha::polarStar($spica->star, 180)],
        [Ayanamsha::Raman, CustomAyanamsha::linear(397, 50 + 1 / 3)],
    ];
    foreach ($own as [$named, $custom]) {
        $want = AstroEph::ayanamsha($named, $t)->trueDeg;
        near(AstroEph::ayanamsha($custom, $t)->trueDeg, $want, $named->name, 1e-6);
    }
    $custom = CustomAyanamsha::fromValue(epochJd: 2451545, valueDeg: 20);
    near(AstroEph::ayanamsha($custom, Time::julianDate(2451545))->meanDeg, 20, 'custom', 1e-6);

    ok($eph->altitudeAzimuth($spica->star, $kathmandu, $t)->altitudeDeg < 90, 'altitude');
    ok(count($eph->riseSet($spica->star, $kathmandu, $t, $t->addDays(2))) > 6, 'star rises');
    $later = $t->addDays(730);
    $eph->occultations($spica->star, $t, $later);
    $eph->occultationsAt(Body::Venus, $kathmandu, $t, $later);
    ok($eph->heliacalEvents(Body::Venus, $kathmandu, $t, $later) !== [], 'Venus appears');
};

$tests['an asteroid from its orbit'] = static function () use ($eph): void {
    $t = Time::utc(2026);
    $o = $eph->orbit(Body::Ceres, $t);
    $elements = new Elements(
        epochJd: $t->toJulianDate(TimeScale::Tdb),
        perihelionDistanceAu: $o->perihelionDistanceAu,
        eccentricity: $o->eccentricity,
        inclinationDeg: $o->inclinationDeg,
        nodeDeg: $o->nodeDeg,
        argPerihelionDeg: $o->argPerihelionDeg,
        perihelionTimeJd: $o->perihelionTimeJdTdb,
    );
    $ceres = $eph->smallBody($elements, $t, $t->addDays(100));
    $later = $t->addDays(60);
    $want = $eph->position(Body::Ceres, $later)->longitudeDeg;
    near($eph->smallBodyPosition($ceres, $later)->longitudeDeg, $want, 'Ceres', 1e-4);
    $ceres->close();
    throws(ErrorCode::Null, static fn () => $eph->smallBodyPosition($ceres, $later));
};

$tests['houses, sky and the rest'] = static function () use ($eph, $kathmandu, $lahiri): void {
    $t = Time::utc(2026, 6, 1, 12);
    $placidus = HouseSystem::Placidus;
    $h = $eph->houses($kathmandu, $t, $placidus);
    near(AstroEph::houseOf($h, $h->cuspsDeg[6]), 7, 'house 7');
    ok($eph->houseSpeeds($kathmandu, $t, $placidus)->ascendantDegDay > 100, 'speed');
    $house = $eph->housePosition(Body::Sun, $kathmandu, $t, $placidus);
    ok($house >= 1 && $house < 13, 'house of the Sun');
    ok($eph->gauquelinSector(Body::Sun, $kathmandu, $t) < 37, 'sector');
    near($eph->siderealTime($t, $kathmandu->longitudeDeg), $h->armcDeg, 'sidereal time', 1e-6);
    ok(abs($eph->equationOfTime($t)) < 1000, 'equation of time');
    ok($eph->appearance(Body::Venus, $t)->magnitude < -3, 'Venus is bright');
    foreach (Twilight::cases() as $twilight) {
        $options = RiseSetOptions::twilight($twilight);
        $dark = $eph->nextRiseSet(Body::Sun, $kathmandu, $t, RiseSetKind::Set, $options);
        $sun = $eph->altitudeAzimuth(Body::Sun, $kathmandu, $dark->time);
        near($sun->altitudeDeg, -6 * ($twilight->value + 1), $twilight->name, 1e-3);
    }
    $pole = new Place(89.9, 0);
    throws(ErrorCode::OutOfRange, static fn () => $eph->houses($pole, $t, $placidus));
    ok(AstroEph::bodyFromName('true node') === Body::TrueNode, 'body from name');
    ok(AstroEph::bodyName(Body::MeanNode) === 'Mean Node', 'name of a body');
    ok(AstroEph::bodyFromName('apollo') === 20001862, 'asteroid from name');
    ok(AstroEph::bodyName(20001862) === 'Apollo', 'name of an asteroid');
    ok(AstroEph::houseSystemFromName('koch') === HouseSystem::Koch, 'system from name');
    ok(AstroEph::houseSystemName(HouseSystem::Koch) === 'Koch', 'name of a system');
    ok(AstroEph::ayanamshaFromName('lahiri') === $lahiri, 'ayanamsha from name');
    ok(AstroEph::ayanamshaName($lahiri) !== '', 'name of an ayanamsha');
    ok(preg_match('/^\d+\.\d+\.\d+$/', AstroEph::libraryVersion()) === 1, 'version');

    $end = $t->addDays(31);
    ok(count($eph->closestAndFarthest(Body::Moon, Body::Earth, $t, $end)) === 2, 'distances');
    ok($eph->nodeCrossings(Body::Moon, $t, $end) !== [], 'nodes');
    ok($eph->latitudeExtremes(Body::Moon, $t, $end) !== [], 'latitudes');
    ok($eph->aspects(Body::Moon, Body::Sun, 120, $t, $end) !== [], 'aspects');
    // The great conjunction of 2020 December 21.
    [$from, $to] = [Time::utc(2020, 12), Time::utc(2021)];
    $three = [Body::Sun, Body::Jupiter, Body::Saturn];
    $eph->prepare($from, $to);
    throws(ErrorCode::OutOfRange, fn () => $eph->prepare($to, $from));
    throws(ErrorCode::OutOfRange, fn () => $eph->prepare($t, $t->addDays(501 * 366)));
    $found = $eph->allAspects($three, [0, 90.0, 180], $from, $to);
    ok(count($found) === 1 && $found[0]->angleDeg === 0.0, 'all aspects');
    ok([$found[0]->first, $found[0]->second] === [Body::Jupiter, Body::Saturn], 'great conjunction');
    ok($found[0]->at->time->toUtc()->day === 21, 'day of the great conjunction');
    ok($eph->allAspects([], [0], $from, $to) === [], 'aspects of no bodies');
    ok($eph->allAspects($three, [], $from, $to) === [], 'aspects of no angles');
    throws(ErrorCode::OutOfRange, fn () => $eph->allAspects($three, [181], $from, $to));
    throws(ErrorCode::NotFinite, fn () => $eph->allAspects($three, ['90'], $from, $to));
    ok($eph->longitudeCrossings(Body::Moon, 100, $t, $end) !== [], 'crossings');
    [$again] = $eph->heliocentricCrossings(Body::Earth, 10, $t, $t->addDays(365));
    near($eph->heliocentricLongitude(Body::Earth, $again->time), 10, 'from the Sun', 1e-6);
    foreach ($eph->moonPhases($t, $end) as $e) {
        if ($e->phase === MoonPhaseKind::New) {
            $evening = $e->at->time->addDays(1);
            ok($eph->crescent($kathmandu, $evening) !== null, 'crescent');
            ok($eph->crescentOdeh($kathmandu, $evening) !== null, 'crescent by Odeh');
        }
    }
    ok($eph->solarEclipseView($kathmandu, $t)->kind === EclipseKind::None, 'no eclipse');
    ok($eph->lunarEclipseView($t)->kind === EclipseKind::None, 'no lunar eclipse');
    ok(count($eph->observe(Body::Moon, $t, $kathmandu)->positionKm) === 3, 'from a place');
};

$tests['data, errors and memory'] = static function () use ($eph): void {
    [$start, $end] = $eph->coverage(Body::Mars);
    ok($start->toLocal(0)->year <= 1850 && $end->toLocal(0)->year >= 2149, 'coverage');
    ok($eph->coverage(123456) === null, 'no coverage');
    [$t, $before] = [Time::utc(2026), Time::local(1200, 1, 1, 0, 0, 0, 0)];
    throws(ErrorCode::NoCoverage, static fn () => $eph->position(Body::Mars, $before));
    throws(ErrorCode::BadCode, static fn () => $eph->position(2000000099, $before));
    throws(ErrorCode::NotFinite, static fn () => $eph->position(Body::Mars, new Time(NAN)));
    throws(ErrorCode::Io, static fn () => Engine::loadFile('/no/such.aeph'));
    throws(ErrorCode::InvalidFile, static fn () => Engine::loadBytes('nonsense'));
    ok($eph->positions([], $t) === [], 'nothing');
    $named = $eph->positions(['sun' => Body::Sun, 'moon' => 301], $t);
    ok($named['moon'] == $eph->position(Body::Moon, $t), 'keys stay');

    $fixed = Engine::loadBuiltIn();
    $fixed->setFixedDeltaT(100);
    ok($fixed->deltaT($t)->seconds === 100.0, 'fixed Delta T');
    $fixed->setFixedDeltaT(null);
    ok($fixed->deltaT($t) == $eph->deltaT($t), 'Delta T again');
    $fixed->setTidalAcceleration(-25.858);
    $fixed->close();
    $fixed->close();
    throws(ErrorCode::Null, static fn () => $fixed->position(Body::Mars, $t));

    $file = getenv('AEPH_FILE');
    if ($file !== false) {
        $bytes = (string) file_get_contents($file);
        [$one, $two] = [Engine::loadFile($file), Engine::loadBytes($bytes)];
        ok($one->coverage(Body::Mars) == $two->coverage(Body::Mars), 'data files');
        $one->addBytes($bytes);
        $one->addFile($file);
    }

    $memory = 0;
    for ($i = 0; $i < 3000; $i++) {
        if ($i === 1000) {
            $memory = memory_get_usage();
        }
        Engine::loadBuiltIn()->moonPhases($t, $t->addDays(30));
    }
    ok(memory_get_usage() - $memory < 10_000, 'memory stays');
};

$tests['only whole numbers of the library'] = static function () use ($eph): void {
    $t = Time::utc(2026);
    foreach ([2 ** 32 + 301, -(2 ** 32) + 10] as $wrong) {
        throws(ErrorCode::BadCode, static fn () => $eph->position($wrong, $t));
        throws(ErrorCode::BadCode, static fn () => $eph->positions([Body::Sun, $wrong], $t));
        throws(ErrorCode::BadCode, static fn () => AstroEph::bodyName($wrong));
        throws(ErrorCode::InvalidDate, static fn () => Time::utc($wrong));
        throws(ErrorCode::InvalidDate, static fn () => Time::local(1990, 7, 4, $wrong, 0, 0, 0));
    }
    throws(ErrorCode::InvalidDate, static fn () => Time::local(1990, 7, 4, 18.75, 0, 0, 0));
    throws(ErrorCode::InvalidDate, static fn () => Time::calendar(1990, 7, 4, 18, 30.5));
    throws(ErrorCode::InvalidDate, static fn () => Time::utc(1990, 7, NAN));
    ok(Time::utc(1990.0, 7, 4) == Time::utc(1990, 7, 4), 'whole floats');
};

$tests['dates read back in their calendar'] = static function (): void {
    // A birth long ago, when the Julian calendar was in use.
    $t = Time::calendar(1452, 4, 15, 21, 40);
    $d = $t->toCalendar();
    ok([$d->year, $d->month, $d->day, $d->hour, $d->minute] === [1452, 4, 15, 21, 40], 'birth');
    ok($t->toCalendar(calendar: Calendar::Gregorian)->day === 24, 'Gregorian');
    ok($t->toLocal(0)->day === 24, 'a local date is Gregorian');
    $d = Time::calendar(-43, 3, 15, scale: TimeScale::Tt)->toCalendar(TimeScale::Tt);
    ok([$d->year, $d->month, $d->day, $d->hour, $d->second] === [-43, 3, 15, 0, 0.0], 'ides');
};

$tests['the usual air'] = static function () use ($eph, $kathmandu): void {
    $dusk = RiseSetOptions::twilight(Twilight::Civil);
    ok([$dusk->pressureHpa, $dusk->temperatureC] === [1010.0, 10.0], 'twilight');
    $rise = static fn (RiseSetOptions $o) => $eph
        ->nextRiseSet(Body::Sun, $kathmandu, Time::utc(2026), RiseSetKind::Rise, $o)->time;
    $none = new RiseSetOptions(Refraction::Bennett, pressureHpa: 0, temperatureC: 0);
    ok($rise($none) == $rise(new RiseSetOptions(Refraction::Bennett)), 'no pressure');
};

$tests['a library of another version is refused'] = static function (): void {
    $folder = sys_get_temp_dir() . '/astroeph-test-' . getmypid();
    $root = dirname(__DIR__);
    // A file, not `php -r`: Windows drops the quotes in the code of a command.
    $code = '<?php
        spl_autoload_register(fn ($c) => require __DIR__ . "/src/" . substr($c, 9) . ".php");
        try { AstroEph\\Engine::loadBuiltIn(); echo "loaded"; }
        catch (RuntimeException $e) { echo $e->getMessage(); }';
    try {
        copy_folder("$root/prebuilt", "$folder/prebuilt");
        copy_folder("$root/src", "$folder/src");
        file_put_contents("$folder/check.php", $code);
        $run = static fn (): string => (string) shell_exec(implode(' ', array_map(
            escapeshellarg(...),
            [PHP_BINARY, '-d', 'ffi.enable=1', "$folder/check.php"],
        )));
        ok($run() === 'loaded', 'the right library');
        $header = (string) file_get_contents("$folder/src/native.h");
        foreach ([
            preg_replace('/AEPH_INTERFACE = \d+/', 'AEPH_INTERFACE = 1', $header),
            $header . "int32_t aeph_newer_function(void);\n",
        ] as $other) {
            file_put_contents("$folder/src/native.h", $other);
            ok(str_contains($run(), 'build it again'), 'another library');
        }
    } finally {
        remove($folder);
    }
};

$failed = 0;
foreach ($tests as $name => $test) {
    try {
        $test();
        echo "ok      $name\n";
    } catch (Throwable $e) {
        $failed++;
        echo "FAILED  $name\n        $e\n";
    }
}
echo "$checks checks, $failed of ", count($tests), " tests failed\n";
exit($failed === 0 ? 0 : 1);
