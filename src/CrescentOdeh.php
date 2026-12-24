<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** Can the thin crescent Moon be seen? Odeh's method. */
final readonly class CrescentOdeh
{
    public function __construct(
        /** Best time to look. */
        public Time $time,
        /** Difference of altitude, degrees. */
        public float $arcvDeg,
        /** Difference of azimuth, degrees. */
        public float $dazDeg,
        /** Angle between Sun and Moon, degrees. */
        public float $arclDeg,
        /** Width of the crescent, arcminutes. */
        public float $widthArcmin,
        /** Odeh's V. */
        public float $v,
        /** Odeh's zone, 0 = A (visible to the naked eye) to 3 = D (not visible). */
        public int $zone,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            Time::fromNative($n->time),
            $n->arcv_deg,
            $n->daz_deg,
            $n->arcl_deg,
            $n->width_arcmin,
            $n->v,
            $n->zone,
        );
    }
}
