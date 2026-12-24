<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum Correction: int
{
    /** Geometric: both bodies at the same instant. Same as state. */
    case None = 0;

    /**
     * Astrometric: the target where it was when the light now arriving left it (light-time
     * correction). Matches JPL/NAIF "LT".
     */
    case LightTime = 1;

    /**
     * Apparent direction: light-time plus stellar aberration due to the observer's barycentric
     * velocity (relativistic formula). Matches JPL/NAIF "LT+S" to within second-order aberration
     * terms (< 1 mas). Gravitational light deflection is not applied.
     */
    case LightTimeAberration = 2;

    /**
     * Apparent place: light-time, gravitational light deflection by the Sun, Jupiter and Saturn,
     * then stellar aberration. This is what an (airless) telescope sees; JPL Horizons' "apparent"
     * quantities use the same corrections.
     */
    case Apparent = 3;
}
