<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** Where a body is in the zodiac and how it moves. */
final readonly class Position
{
    public function __construct(
        /** Apparent ecliptic longitude, degrees, 0 to 360, in the zodiac asked for. */
        public float $longitudeDeg,
        /** Apparent ecliptic latitude, degrees, north positive. */
        public float $latitudeDeg,
        /** Distance, AU (0 for points without one, such as the nodes). */
        public float $distanceAu,
        /** Change of longitude, degrees a day (negative: retrograde). */
        public float $longitudeSpeedDegDay,
        /** Change of latitude, degrees a day. */
        public float $latitudeSpeedDegDay,
        /** Change of distance, AU a day. */
        public float $distanceSpeedAuDay,
        /** Right ascension, degrees, 0 to 360 (equator of date, any zodiac). */
        public float $rightAscensionDeg,
        /** Declination, degrees, north positive. */
        public float $declinationDeg,
        /** Change of right ascension, degrees a day. */
        public float $rightAscensionSpeedDegDay,
        /** Change of declination, degrees a day. */
        public float $declinationSpeedDegDay,
        /** True if the longitude is decreasing, else false. */
        public bool $isRetrograde,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            $n->longitude_deg,
            $n->latitude_deg,
            $n->distance_au,
            $n->longitude_speed_deg_day,
            $n->latitude_speed_deg_day,
            $n->distance_speed_au_day,
            $n->right_ascension_deg,
            $n->declination_deg,
            $n->right_ascension_speed_deg_day,
            $n->declination_speed_deg_day,
            $n->is_retrograde !== 0,
        );
    }
}
