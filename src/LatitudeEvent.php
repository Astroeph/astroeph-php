<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** A crossing of the ecliptic, or a greatest latitude. */
final readonly class LatitudeEvent
{
    public function __construct(
        /** When. */
        public EventTime $at,
        /** Tropical longitude then, degrees. */
        public float $longitudeDeg,
        /** Latitude then, degrees. */
        public float $latitudeDeg,
        /** True going north, or at the northernmost point; else false. */
        public bool $isNorth,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->at),
            $n->longitude_deg,
            $n->latitude_deg,
            $n->is_north !== 0,
        );
    }
}
