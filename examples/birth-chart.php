<?php

/** A sidereal (Lahiri) birth chart with sunrise and the next solar eclipse. */

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use AstroEph\AstroEph;
use AstroEph\Ayanamsha;
use AstroEph\Body;
use AstroEph\Engine;
use AstroEph\HouseSystem;
use AstroEph\Place;
use AstroEph\RiseSetKind;
use AstroEph\Time;

$eph = Engine::loadBuiltIn();
$place = new Place(latitudeDeg: 27.7172, longitudeDeg: 85.324, heightM: 1400);
$zone = new DateTimeZone('Asia/Kathmandu');
$birth = Time::fromDateTime(new DateTimeImmutable('1990-07-04 18:45', $zone));
$lahiri = Ayanamsha::Lahiri;

$houses = $eph->houses($place, $birth, HouseSystem::Placidus, $lahiri);
printf("Ascendant %.4f\n", $houses->ascendantDeg);

$bodies = [
    Body::Sun,
    Body::Moon,
    Body::Mercury,
    Body::Venus,
    Body::Mars,
    Body::Jupiter,
    Body::Saturn,
    Body::TrueNode,
];
foreach ($eph->positions($bodies, $birth, $place, $lahiri) as $i => $p) {
    printf(
        "%-10s %.4f %s house %d\n",
        AstroEph::bodyName($bodies[$i]),
        $p->longitudeDeg,
        $p->isRetrograde ? 'R' : ' ',
        AstroEph::houseOf($houses, $p->longitudeDeg),
    );
}

$rise = $eph->nextRiseSet(Body::Sun, $place, $birth, RiseSetKind::Rise);
echo 'Next sunrise ', $rise?->time->toDateTime()->setTimezone($zone)->format('c'), "\n";

[$eclipse] = $eph->solarEclipses($birth, $birth->addDays(400));
echo 'Next solar eclipse ', $eclipse->greatest->time->toDateTime()->format('c'), "\n";
