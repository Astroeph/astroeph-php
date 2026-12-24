<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** How a planet or the Moon looks. */
final readonly class Appearance
{
    public function __construct(
        /** Angle Sun-body-Earth, degrees. */
        public float $phaseAngleDeg,
        /** Lit fraction of the disc, 0 to 1. */
        public float $illuminatedFraction,
        /** Angle from the Sun, degrees. */
        public float $elongationDeg,
        /** Distance from the Sun, AU. */
        public float $sunDistanceAu,
        /** Distance from the Earth, AU. */
        public float $earthDistanceAu,
        /** V magnitude; NaN if unknown. */
        public float $magnitude,
        /** Saturn's magnitude without its rings; NaN for other bodies. */
        public float $saturnGlobeMagnitude,
        /** Apparent diameter, arcseconds. */
        public float $angularDiameterArcsec,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            $n->phase_angle_deg,
            $n->illuminated_fraction,
            $n->elongation_deg,
            $n->sun_distance_au,
            $n->earth_distance_au,
            $n->magnitude,
            $n->saturn_globe_magnitude,
            $n->angular_diameter_arcsec,
        );
    }
}
