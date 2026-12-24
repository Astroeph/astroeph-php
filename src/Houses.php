<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** House cusps and angles, in the zodiac asked for. */
final readonly class Houses
{
    public function __construct(
        /** @var list<float> Starts of houses 1-12, degrees (the first is house 1). */
        public array $cuspsDeg,
        /** Ascendant, degrees. */
        public float $ascendantDeg,
        /** Midheaven, degrees. */
        public float $mcDeg,
        /** Right ascension of the meridian (sidereal time), degrees. */
        public float $armcDeg,
        /** Vertex, degrees. */
        public float $vertexDeg,
        /** East point (equatorial ascendant), degrees. */
        public float $eastPointDeg,
        /** True obliquity of the ecliptic, degrees. */
        public float $obliquityDeg,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            Native::floats($n->cusps_deg, 12),
            $n->ascendant_deg,
            $n->mc_deg,
            $n->armc_deg,
            $n->vertex_deg,
            $n->east_point_deg,
            $n->obliquity_deg,
        );
    }
}
