<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum StarCatalogue: int
{
    /** Fifth Fundamental Catalogue (1988, 1991): about 0.2″ today. */
    case Fk5 = 0;

    /**
     * L. Boss, Preliminary General Catalogue (1910), for stars the FK5 leaves out: about 1″ today
     * (a few double stars up to 4″), growing by 1″ to 2″ per century. No parallax or radial
     * velocity. Good for charts, not for occultations.
     */
    case Boss1910 = 1;
}
