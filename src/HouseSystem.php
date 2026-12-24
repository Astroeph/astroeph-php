<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum HouseSystem: int
{
    /** Whole-sign houses. */
    case WholeSign = 1;

    /** Equal houses from the Ascendant. */
    case Equal = 2;

    /** Equal houses from the MC. */
    case EqualMc = 3;

    /** Equal houses with the Ascendant in the middle of house 1. */
    case Vehlow = 4;

    /** Porphyry (trisected quadrants). */
    case Porphyry = 5;

    /** Sripati (midpoints of Porphyry cusps). */
    case Sripati = 6;

    /** Placidus (time-trisected semi-arcs of each degree). */
    case Placidus = 7;

    /** Koch (birthplace system). */
    case Koch = 8;

    /** Regiomontanus (equator divided). */
    case Regiomontanus = 9;

    /** Campanus (prime vertical divided). */
    case Campanus = 10;

    /** Alcabitius (semi-arc of the Ascendant divided). */
    case Alcabitius = 11;

    /** Meridian / axial (equator projected along hour circles). */
    case Meridian = 12;

    /** Morinus (equator projected along ecliptic meridians). */
    case Morinus = 13;

    /** Topocentric (Polich–Page). */
    case Topocentric = 14;

    /** Equal houses from 0° Aries (natural houses). */
    case EqualAries = 15;

    /** Carter's poli-equatorial houses. */
    case Carter = 16;

    /** Krusinski–Pisa (circle through Ascendant and zenith). */
    case Krusinski = 17;

    /** Horizontal / azimuthal (horizon divided by vertical circles). */
    case Horizontal = 18;

    /** APC: Ascendant parallel circle (Knegt). */
    case Apc = 19;

    /** Pullen sinusoidal delta. */
    case PullenSd = 20;

    /** Pullen sinusoidal ratio. */
    case PullenSr = 21;

    /** Sunshine (Makransky). */
    case Sunshine = 22;
}
