<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** A point of the northern or southern limit of an eclipse's path. */
final readonly class PathLimit
{
    public function __construct(
        /** Latitude, degrees. */
        public float $latitudeDeg,
        /** Longitude, degrees, east positive. */
        public float $longitudeDeg,
        /** Sun's altitude there, degrees. */
        public float $sunAltitudeDeg,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            $n->latitude_deg,
            $n->longitude_deg,
            $n->sun_altitude_deg,
        );
    }
}
