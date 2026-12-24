<?php

declare(strict_types=1);

namespace AstroEph;

/** Things that need no data: ayanamshas, houses of longitudes, stars and names. */
final class AstroEph
{
    /** An ayanamsha at a moment. */
    public static function ayanamsha(
        Ayanamsha|CustomAyanamsha $sidereal,
        Time $time,
    ): AyanamshaValue {
        return Native::one(
            AyanamshaValue::class,
            'aeph_get_ayanamsha',
            Native::zodiac($sidereal),
            $time->native(),
        );
    }

    /** The house a longitude is in: 4.5 is the middle of house 4. */
    public static function houseOf(Houses $houses, float $longitudeDeg): float
    {
        $n = Native::make('aeph_houses[1]');
        foreach ($houses->cuspsDeg as $i => $cusp) {
            $n[0]->cusps_deg[$i] = $cusp;
        }
        $n[0]->ascendant_deg = $houses->ascendantDeg;
        $n[0]->mc_deg = $houses->mcDeg;
        $n[0]->armc_deg = $houses->armcDeg;
        $n[0]->vertex_deg = $houses->vertexDeg;
        $n[0]->east_point_deg = $houses->eastPointDeg;
        $n[0]->obliquity_deg = $houses->obliquityDeg;
        return Native::number('aeph_house_of', $n, $longitudeDeg);
    }

    /** A built-in star by name, "alpha Vir", "61 Cyg" or "HD 116658"; null if unknown. */
    public static function findStar(string $name): ?NamedStar
    {
        return Native::maybe(NamedStar::class, 'aeph_find_star', $name);
    }

    /** The constellation at a right ascension and declination of J2000 (ICRS). */
    public static function findConstellation(
        float $rightAscensionDeg,
        float $declinationDeg,
    ): Constellation {
        return Native::one(
            Constellation::class,
            'aeph_find_constellation',
            $rightAscensionDeg,
            $declinationDeg,
        );
    }

    /**
     * All built-in stars.
     *
     * @return list<NamedStar>
     */
    public static function namedStars(): array
    {
        $stars = [];
        $count = Native::library()->aeph_star_count();
        for ($i = 0; $i < $count; $i++) {
            $stars[] = Native::one(NamedStar::class, 'aeph_star_at', $i);
        }
        return $stars;
    }

    /** English name. */
    public static function bodyName(Body|int $body): string
    {
        return Native::text('aeph_body_name', Native::code($body));
    }

    /** English name. */
    public static function houseSystemName(HouseSystem $system): string
    {
        return Native::text('aeph_house_system_name', $system->value);
    }

    /** English name. */
    public static function ayanamshaName(Ayanamsha $ayanamsha): string
    {
        return Native::text('aeph_ayanamsha_name', $ayanamsha->value);
    }

    /** The body with this English name. */
    public static function bodyFromName(string $name): Body|int
    {
        $code = Native::codeOf('aeph_body_from_name', $name);
        return Body::tryFrom($code) ?? $code;
    }

    /** The house system with this English name. */
    public static function houseSystemFromName(string $name): HouseSystem
    {
        return HouseSystem::from(Native::codeOf('aeph_house_system_from_name', $name));
    }

    /** The ayanamsha with this English name. */
    public static function ayanamshaFromName(string $name): Ayanamsha
    {
        return Ayanamsha::from(Native::codeOf('aeph_ayanamsha_from_name', $name));
    }

    /** Version of the calculation library. */
    public static function libraryVersion(): string
    {
        return Native::text('aeph_version');
    }
}
