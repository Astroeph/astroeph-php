<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum Frame: int
{
    /** ICRF axes (the frame of the JPL ephemerides; for geocentric vectors, the GCRS). */
    case Icrf = 0;

    /** J2000 mean ecliptic and equinox (IAU 2006 obliquity, with frame bias). */
    case EclipticJ2000 = 1;

    /** Mean equator and mean equinox of date (IAU 2006 precession). */
    case MeanEquatorOfDate = 2;

    /**
     * True equator and true equinox of date (IAU 2006 precession, IAU 2000A_R06 nutation): the
     * frame of apparent right ascension and declination.
     */
    case TrueEquatorOfDate = 3;

    /** Ecliptic of date, mean equinox of date (precession only). */
    case MeanEclipticOfDate = 4;

    /**
     * Ecliptic of date, true equinox of date (precession and nutation in longitude): the frame of
     * apparent ("tropical") ecliptic longitude.
     */
    case TrueEclipticOfDate = 5;
}
