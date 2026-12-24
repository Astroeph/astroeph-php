<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** A closest or farthest point. */
final readonly class DistanceExtreme
{
    public function __construct(
        /** When. */
        public EventTime $at,
        /** Distance then, km. */
        public float $distanceKm,
        /** True for the farthest point (apogee, aphelion), false for the closest. */
        public bool $isFarthest,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->at),
            $n->distance_km,
            $n->is_farthest !== 0,
        );
    }
}
