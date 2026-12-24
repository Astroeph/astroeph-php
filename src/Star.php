<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** The catalogue position and motion of a star. */
final readonly class Star
{
    public function __construct(
        /** Right ascension at the epoch, degrees (ICRS). */
        public float $raDeg,
        /** Declination at the epoch, degrees (ICRS). */
        public float $decDeg,
        /** Epoch, Julian date (TT): 2451545.0 for J2000. */
        public float $epochJd,
        /** Proper motion in right ascension times cos(declination), mas a year. */
        public float $pmRaMasYr,
        /** Proper motion in declination, mas a year. */
        public float $pmDecMasYr,
        /** Parallax, mas (0: unknown). */
        public float $parallaxMas,
        /** Radial velocity, km/s (positive: going away). */
        public float $radialVelocityKmS,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            $n->ra_deg,
            $n->dec_deg,
            $n->epoch_jd,
            $n->pm_ra_mas_yr,
            $n->pm_dec_mas_yr,
            $n->parallax_mas,
            $n->radial_velocity_km_s,
        );
    }
}
