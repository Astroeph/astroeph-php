<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** The Moon covering a planet or star, seen from one place. */
final readonly class LocalOccultation
{
    public function __construct(
        /** Middle of the event. */
        public EventTime $maximum,
        /** Target disappears; null if there is none. */
        public ?EventTime $disappearance,
        /** Target reappears; null if there is none. */
        public ?EventTime $reappearance,
        /** Least distance from the Moon's centre, in Moon radii. */
        public float $minSeparationMoonRadii,
        /** Moon's altitude at the middle, degrees. */
        public float $moonAltitudeDeg,
        /** Sun's altitude at the middle, degrees. */
        public float $sunAltitudeDeg,
        /** True if the target is wholly covered. */
        public bool $isCentral,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->maximum),
            $n->has_disappearance !== 0 ? EventTime::fromNative($n->disappearance) : null,
            $n->has_reappearance !== 0 ? EventTime::fromNative($n->reappearance) : null,
            $n->min_separation_moon_radii,
            $n->moon_altitude_deg,
            $n->sun_altitude_deg,
            $n->is_central !== 0,
        );
    }
}
