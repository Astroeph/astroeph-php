<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** Mercury or Venus in front of the Sun. */
final readonly class Transit
{
    public function __construct(
        /** The planet closest to the centre of the Sun. */
        public EventTime $greatest,
        /** From the first touch of the discs to the last (contacts I and IV). */
        public EclipsePhase $exterior,
        /**
         * While the whole planet is in front of the Sun (contacts II and III); null if there is
         * none.
         */
        public ?EclipsePhase $interior,
        /** Least distance between the two centres, arcseconds. */
        public float $separationArcsec,
        /** The same in units of the Sun's semi-diameter. */
        public float $separationSunRadii,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->greatest),
            EclipsePhase::fromNative($n->exterior),
            $n->has_interior !== 0 ? EclipsePhase::fromNative($n->interior) : null,
            $n->separation_arcsec,
            $n->separation_sun_radii,
        );
    }
}
