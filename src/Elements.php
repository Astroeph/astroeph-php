<?php

declare(strict_types=1);

namespace AstroEph;

/** Orbit of an asteroid or comet (ecliptic and equinox of J2000). */
final readonly class Elements
{
    public function __construct(
        /** Epoch, Julian date (TDB). */
        public float $epochJd,
        /** Semi-major axis times (1 - eccentricity), AU. */
        public float $perihelionDistanceAu,
        public float $eccentricity,
        public float $inclinationDeg,
        /** Longitude of the ascending node, degrees. */
        public float $nodeDeg,
        /** Argument of the perihelion, degrees. */
        public float $argPerihelionDeg,
        /** Perihelion passage, Julian date (TDB). */
        public float $perihelionTimeJd,
    ) {
    }

    /** @internal */
    public function native(): \FFI\CData
    {
        $n = Native::make('aeph_elements[1]');
        $n[0]->epoch_jd = $this->epochJd;
        $n[0]->q_au = $this->perihelionDistanceAu;
        $n[0]->eccentricity = $this->eccentricity;
        $n[0]->i_deg = $this->inclinationDeg;
        $n[0]->node_deg = $this->nodeDeg;
        $n[0]->peri_deg = $this->argPerihelionDeg;
        $n[0]->tp_jd = $this->perihelionTimeJd;
        return $n;
    }
}
