<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** Position and velocity, with the same direction in angles. */
final readonly class State
{
    public function __construct(
        /** @var list<float> Position x, y, z, km. */
        public array $positionKm,
        /** @var list<float> Velocity x, y, z, km/s. */
        public array $velocityKmS,
        /** Longitude, or right ascension for equator axes, degrees, 0 to 360. */
        public float $longitudeDeg,
        /** Latitude, or declination for equator axes, degrees. */
        public float $latitudeDeg,
        /** Distance, AU. */
        public float $distanceAu,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            Native::floats($n->position_km, 3),
            Native::floats($n->velocity_km_s, 3),
            $n->longitude_deg,
            $n->latitude_deg,
            $n->distance_au,
        );
    }
}
