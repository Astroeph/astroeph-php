<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum HeliacalKind: int
{
    /** First morning visibility (heliacal rising). */
    case MorningFirst = 0;

    /**
     * Last morning visibility (Mercury, Venus); acronychal rising for outer planets and stars (an
     * evening event).
     */
    case MorningLast = 1;

    /**
     * First evening visibility (Mercury, Venus); cosmic setting for outer planets and stars (a
     * morning event).
     */
    case EveningFirst = 2;

    /** Last evening visibility (heliacal setting). */
    case EveningLast = 3;
}
