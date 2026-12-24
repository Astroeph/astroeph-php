<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** A solar eclipse seen from one place. */
final readonly class LocalSolarEclipse
{
    public function __construct(
        /** Greatest eclipse here. */
        public EventTime $maximum,
        /** First and last contact. */
        public EclipsePhase $partial,
        /** Begin and end of totality or the ring; null if there is none. */
        public ?EclipsePhase $central,
        /** Covered fraction of the Sun's diameter. */
        public float $magnitude,
        /** Covered fraction of the Sun's disc. */
        public float $obscuration,
        /** Sun's altitude at maximum, degrees (negative: below the horizon). */
        public float $sunAltitudeDeg,
        /** EclipseKind, as seen here. */
        public EclipseKind $kind,
        /** Saros series. */
        public int $saros,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->maximum),
            EclipsePhase::fromNative($n->partial),
            $n->has_central !== 0 ? EclipsePhase::fromNative($n->central) : null,
            $n->magnitude,
            $n->obscuration,
            $n->sun_altitude_deg,
            EclipseKind::from($n->kind),
            $n->saros,
        );
    }
}
