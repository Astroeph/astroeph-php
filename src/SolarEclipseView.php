<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** What a solar eclipse looks like from a place at one moment. */
final readonly class SolarEclipseView
{
    public function __construct(
        /** Covered fraction of the Sun's diameter. */
        public float $magnitude,
        /** Covered fraction of the Sun's disc. */
        public float $obscuration,
        /** Moon's apparent diameter divided by the Sun's. */
        public float $diameterRatio,
        /** Distance between the centres, degrees. */
        public float $separationDeg,
        /** Sun's altitude, degrees. */
        public float $sunAltitudeDeg,
        /** Sun's azimuth, degrees. */
        public float $sunAzimuthDeg,
        /** EclipseKind (EclipseKind.None if the Moon is off the Sun). */
        public EclipseKind $kind,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            $n->magnitude,
            $n->obscuration,
            $n->diameter_ratio,
            $n->separation_deg,
            $n->sun_altitude_deg,
            $n->sun_azimuth_deg,
            EclipseKind::from($n->kind),
        );
    }
}
