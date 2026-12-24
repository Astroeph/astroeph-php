<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

enum Ayanamsha: int
{
    /** Lahiri. */
    case Lahiri = 1;

    /** Fagan-Bradley. */
    case FaganBradley = 2;

    /** Sri Yukteshwar. */
    case Yukteshwar = 3;

    /** B. V. Raman. */
    case Raman = 4;

    /** Krishnamurti (KP). */
    case Krishnamurti = 5;

    /** True Chitra. */
    case TrueChitra = 6;

    /** True Revati. */
    case TrueRevati = 7;

    /** True Pushya. */
    case TruePushya = 8;

    /** True Mula. */
    case TrueMula = 9;

    /** Aldebaran 15 Taurus. */
    case Aldebaran15Tau = 10;

    /** Galactic Centre 0 Sagittarius. */
    case GalacticCenter0Sag = 11;

    /** Galactic Centre mid-Mula (Wilhelm). */
    case GalacticCenterMidMula = 12;

    /** Galactic Centre 0 Capricorn (Cochrane). */
    case GalacticCenter0Cap = 13;

    /** Galactic equator node 0 Sagittarius. */
    case GalacticEquator0Sag = 14;

    /** Babylonian (Huber). */
    case BabylonianHuber = 15;

    /** Babylonian (Britton). */
    case BabylonianBritton = 16;

    /** Surya Siddhanta (libration). */
    case SuryaSiddhantaLibration = 17;

    /** J2000. */
    case J2000 = 18;

    /** J1900. */
    case J1900 = 19;

    /** B1950. */
    case B1950 = 20;

    /** Babylonian (Kugler). */
    case BabylonianKugler = 21;

    /** Lahiri (Indian Astronomical Ephemeris). */
    case LahiriIae = 22;

    /** DeLuce. */
    case DeLuce = 23;

    /** Surya Siddhanta (Chitra). */
    case SuryaSiddhantaChitra = 24;

    /** Surya Siddhanta (Revati). */
    case SuryaSiddhantaRevati = 25;

    /** Chandra Hari (AD 238). */
    case ChandraHari = 26;

    /** True Sheoran. */
    case TrueSheoran = 27;

    /** Hipparchus (-127). */
    case Hipparchus = 28;

    /** Aryabhata (499). */
    case Aryabhata = 29;

    /** Babylonian (Kugler 2). */
    case BabylonianKugler2 = 30;

    /** Babylonian (Kugler 3). */
    case BabylonianKugler3 = 31;

    /** Djwhal Khul. */
    case DjwhalKhul = 32;

    /** Galactic Centre (Gil Brand). */
    case GalacticCenterGilBrand = 33;

    /** Galactic equator (Fiorenza). */
    case GalacticEquatorFiorenza = 34;

    /** Lahiri (1940, Panchanga Darpan). */
    case Lahiri1940 = 35;

    /** Lahiri (VP285). */
    case LahiriVp285 = 36;

    /** KP (Senthilathiban). */
    case KrishnamurtiSenthilathiban = 37;

    /** Aryabhata (499, mean Sun). */
    case AryabhataMeanSun = 38;

    /** Surya Siddhanta (mean Sun). */
    case SuryaSiddhantaMeanSun = 39;

    /** Galactic equator mid-Mula. */
    case GalacticEquatorMidMula = 40;

    /** Galactic equator 0 Sagittarius (2017 pole). */
    case GalacticEquatorModern0Sag = 41;

    /** Aryabhata (522, Saka 444). */
    case Aryabhata522 = 42;
}
