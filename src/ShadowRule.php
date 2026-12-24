<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum ShadowRule: int
{
    /** Earth's radius enlarged by 1/85 (Danjon 1951). */
    case Danjon = 0;

    /** Shadow radii enlarged by 1/50 (Chauvenet 1891). */
    case Chauvenet = 1;

    /** No enlargement (geometric shadow). */
    case None = 2;
}
