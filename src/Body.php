<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** Any other NAIF ID in a loaded data file may be given as a number. */
enum Body: int
{
    /** The Sun. */
    case Sun = 10;

    /** The Moon. */
    case Moon = 301;

    /** Mercury. */
    case Mercury = 199;

    /** Venus. */
    case Venus = 299;

    /** Earth. */
    case Earth = 399;

    /** Mars. */
    case Mars = 499;

    /** Jupiter: its centre. 5 is the barycenter of Jupiter and its moons. */
    case Jupiter = 599;

    /** Saturn: its centre. 6 is the barycenter of Saturn and its moons. */
    case Saturn = 699;

    /** Uranus. */
    case Uranus = 799;

    /** Neptune. */
    case Neptune = 899;

    /** Pluto: its centre. 9 is the barycenter of Pluto and its moons. */
    case Pluto = 999;

    /** Earth–Moon barycenter. */
    case EarthMoonBarycenter = 3;

    /** Solar System barycenter, the origin of the ephemeris. */
    case SolarSystemBarycenter = 0;

    /** Chiron. */
    case Chiron = 20002060;

    /** Ceres. */
    case Ceres = 20000001;

    /** Pallas. */
    case Pallas = 20000002;

    /** Juno. */
    case Juno = 20000003;

    /** Vesta. */
    case Vesta = 20000004;

    /** Pholus. */
    case Pholus = 20005145;

    /** Eris. */
    case Eris = 20136199;

    /** Sedna. */
    case Sedna = 20090377;

    /** Haumea. */
    case Haumea = 20136108;

    /** Makemake. */
    case Makemake = 20136472;

    /** Quaoar. */
    case Quaoar = 20050000;

    /** Orcus. */
    case Orcus = 20090482;

    /** Nessus. */
    case Nessus = 20007066;

    /** Chariklo. */
    case Chariklo = 20010199;

    /** Eros. */
    case Eros = 20000433;

    /** Psyche. */
    case Psyche = 20000016;

    /** Hygiea. */
    case Hygiea = 20000010;

    /** Astraea. */
    case Astraea = 20000005;

    /** The asteroid Lilith (1181); not the Moon's apogee of the same name. */
    case AsteroidLilith = 20001181;

    /** The Moon's true (osculating) ascending node: Rahu. */
    case TrueNode = 2000000001;

    /** The Moon's mean ascending node: mean Rahu. */
    case MeanNode = 2000000002;

    /** The Moon's mean apogee: Lilith, the Black Moon. */
    case Lilith = 2000000003;

    /** The Moon's osculating apogee ("true" Lilith), which swings up to 30° around the mean one. */
    case TrueLilith = 2000000004;

    /**
     * The Moon's apogee interpolated between its actual passages, up to about 5° from the mean one
     * ("interpolated" or "natural" Lilith). Needs data for about six and a half months on each
     * side.
     */
    case InterpolatedLilith = 2000000005;

    /** Hypothetical: Cupido (Hamburg School). */
    case Cupido = 2000000006;

    /** Hypothetical: Hades (Hamburg School). */
    case Hades = 2000000007;

    /** Hypothetical: Zeus (Hamburg School). */
    case Zeus = 2000000008;

    /** Hypothetical: Kronos (Hamburg School). */
    case Kronos = 2000000009;

    /** Hypothetical: Apollon (Hamburg School). */
    case Apollon = 2000000010;

    /** Hypothetical: Admetos (Hamburg School). */
    case Admetos = 2000000011;

    /** Hypothetical: Vulkanus (Hamburg School). */
    case Vulkanus = 2000000012;

    /** Hypothetical: Poseidon (Hamburg School). */
    case Poseidon = 2000000013;

    /** Hypothetical: Transpluto (Sevin 1946). */
    case Transpluto = 2000000014;
}
