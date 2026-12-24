<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** Where a body is in the sky of a place. */
final readonly class Horizontal
{
    public function __construct(
        /** Altitude without refraction, degrees. */
        public float $altitudeDeg,
        /** Azimuth from north through east, degrees, 0 to 360. */
        public float $azimuthDeg,
        /** Hour angle, degrees, -180 to 180 (negative: east of the meridian). */
        public float $hourAngleDeg,
        /** Distance from the place, km. */
        public float $distanceKm,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            $n->altitude_deg,
            $n->azimuth_deg,
            $n->hour_angle_deg,
            $n->distance_km,
        );
    }
}
