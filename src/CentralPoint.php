<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** A point of the central line of a solar eclipse. */
final readonly class CentralPoint
{
    public function __construct(
        /** Latitude, degrees. */
        public float $latitudeDeg,
        /** Longitude, degrees, east positive. */
        public float $longitudeDeg,
        /** Sun's altitude there, degrees. */
        public float $sunAltitudeDeg,
        /** Width of the path there, km. */
        public float $pathWidthKm,
        /** True where total, false where annular. */
        public bool $isTotal,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            $n->latitude_deg,
            $n->longitude_deg,
            $n->sun_altitude_deg,
            $n->path_width_km,
            $n->is_total !== 0,
        );
    }
}
