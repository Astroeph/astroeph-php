<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** Mercury or Venus in front of the Sun, seen from one place. */
final readonly class LocalTransit
{
    public function __construct(
        /** Times and distance as seen from the place. */
        public Transit $transit,
        /** Sun's altitude at the first touch, degrees. */
        public float $sunAltitudeBeginDeg,
        /** Sun's altitude at the middle, degrees. */
        public float $sunAltitudeDeg,
        /** Sun's altitude at the last touch, degrees. */
        public float $sunAltitudeEndDeg,
        /** True if the Sun is up during some of it. */
        public bool $isVisible,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            Transit::fromNative($n->transit),
            $n->sun_altitude_begin_deg,
            $n->sun_altitude_deg,
            $n->sun_altitude_end_deg,
            $n->is_visible !== 0,
        );
    }
}
