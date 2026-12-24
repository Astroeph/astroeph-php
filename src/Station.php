<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** A planet standing still before turning. */
final readonly class Station
{
    public function __construct(
        /** When. */
        public EventTime $at,
        /** Longitude then, degrees. */
        public float $longitudeDeg,
        /** True if it turns retrograde, false if it turns direct. */
        public bool $isTurningRetrograde,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->at),
            $n->longitude_deg,
            $n->is_turning_retrograde !== 0,
        );
    }
}
