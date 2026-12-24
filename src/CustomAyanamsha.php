<?php

declare(strict_types=1);

namespace AstroEph;

/** An ayanamsha of your own. */
final readonly class CustomAyanamsha
{
    private function __construct(
        /** @internal */
        public int $kind,
        /** @internal */
        public float $epoch,
        /** @internal */
        public float $value,
        /** @internal */
        public ?Star $star = null,
    ) {
    }

    /** A mean value (degrees) at a Julian date (TT), moved by precession. */
    public static function fromValue(float $epochJd, float $valueDeg): self
    {
        return new self(-1, $epochJd, $valueDeg);
    }

    /** (year - $zeroYear) times a yearly rate. */
    public static function linear(float $zeroYear, float $arcsecPerYear): self
    {
        return new self(-2, $zeroYear, $arcsecPerYear);
    }

    /** A star fixed at a sidereal longitude. */
    public static function star(Star $star, float $longitudeDeg): self
    {
        return new self(-3, 0.0, $longitudeDeg, $star);
    }

    /** A star fixed at a polar longitude (dhruvaka). */
    public static function polarStar(Star $star, float $longitudeDeg): self
    {
        return new self(-4, 0.0, $longitudeDeg, $star);
    }
}
