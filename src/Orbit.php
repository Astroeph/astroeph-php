<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** Orbit of a body at a moment. Values without meaning for an open orbit are NaN. */
final readonly class Orbit
{
    public function __construct(
        /** Semi-major axis, AU. */
        public float $semiMajorAxisAu,
        /** Eccentricity. */
        public float $eccentricity,
        /** Inclination, degrees. */
        public float $inclinationDeg,
        /** Longitude of the ascending node, degrees. */
        public float $nodeDeg,
        /** Argument of the perihelion, degrees. */
        public float $argPerihelionDeg,
        /** Longitude of the perihelion, degrees. */
        public float $perihelionLongitudeDeg,
        /** Mean anomaly, degrees. */
        public float $meanAnomalyDeg,
        /** True anomaly, degrees. */
        public float $trueAnomalyDeg,
        /** Mean longitude, degrees. */
        public float $meanLongitudeDeg,
        /** Mean motion, degrees a day. */
        public float $meanMotionDegDay,
        /** Period, days. */
        public float $periodDays,
        /** Closest distance, AU. */
        public float $perihelionDistanceAu,
        /** Farthest distance, AU. */
        public float $aphelionDistanceAu,
        /** Perihelion passage, Julian date (TDB). */
        public float $perihelionTimeJdTdb,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            $n->semi_major_axis_au,
            $n->eccentricity,
            $n->inclination_deg,
            $n->node_deg,
            $n->arg_perihelion_deg,
            $n->perihelion_longitude_deg,
            $n->mean_anomaly_deg,
            $n->true_anomaly_deg,
            $n->mean_longitude_deg,
            $n->mean_motion_deg_day,
            $n->period_days,
            $n->perihelion_distance_au,
            $n->aphelion_distance_au,
            $n->perihelion_time_jd_tdb,
        );
    }
}
