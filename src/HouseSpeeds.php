<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** How fast cusps and angles move, degrees a day. */
final readonly class HouseSpeeds
{
    public function __construct(
        /** @var list<float> Houses 1-12 (0 for whole signs, which jump). */
        public array $cuspsDegDay,
        /** Ascendant. */
        public float $ascendantDegDay,
        /** Midheaven. */
        public float $mcDegDay,
        /** Sidereal time. */
        public float $armcDegDay,
        /** Vertex. */
        public float $vertexDegDay,
        /** East point. */
        public float $eastPointDegDay,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            Native::floats($n->cusps_deg_day, 12),
            $n->ascendant_deg_day,
            $n->mc_deg_day,
            $n->armc_deg_day,
            $n->vertex_deg_day,
            $n->east_point_deg_day,
        );
    }
}
