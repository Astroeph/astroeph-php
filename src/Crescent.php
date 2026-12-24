<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** Can the thin crescent Moon be seen? Yallop's method. */
final readonly class Crescent
{
    public function __construct(
        /** Sunset (evening) or sunrise (morning). */
        public Time $sunEvent,
        /** Moonset (evening) or moonrise (morning). */
        public Time $moonEvent,
        /** Best time to look. */
        public Time $bestTime,
        /** Time between the two, minutes. */
        public float $lagMinutes,
        /** Angle between Sun and Moon, degrees. */
        public float $arclDeg,
        /** Difference of altitude, degrees. */
        public float $arcvDeg,
        /** Difference of azimuth, degrees. */
        public float $dazDeg,
        /** Width of the crescent, arcminutes. */
        public float $widthArcmin,
        /** Yallop's q. */
        public float $q,
        /** Yallop's category, 0 = A (easily visible) to 5 = F (not visible). */
        public int $category,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            Time::fromNative($n->sun_event),
            Time::fromNative($n->moon_event),
            Time::fromNative($n->best_time),
            $n->lag_minutes,
            $n->arcl_deg,
            $n->arcv_deg,
            $n->daz_deg,
            $n->width_arcmin,
            $n->q,
            $n->category,
        );
    }
}
