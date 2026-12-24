<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum SeasonKind: int
{
    /** 0°: March equinox. */
    case MarchEquinox = 0;

    /** 90°: June solstice. */
    case JuneSolstice = 1;

    /** 180°: September equinox. */
    case SeptemberEquinox = 2;

    /** 270°: December solstice. */
    case DecemberSolstice = 3;
}
