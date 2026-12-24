<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum EclipseKind: int
{
    /** No eclipse at this moment. */
    case None = 0;

    /** Partial. */
    case Partial = 1;

    /** Total. */
    case Total = 2;

    /** Annular: a ring of Sun remains (solar only). */
    case Annular = 3;

    /** Total along part of the path, annular at the ends (solar only). */
    case Hybrid = 4;

    /** Only the penumbra touches the Moon (lunar only). */
    case Penumbral = 5;
}
