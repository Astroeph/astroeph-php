<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** A lunar eclipse. */
final readonly class LunarEclipse
{
    public function __construct(
        /** Greatest eclipse. */
        public EventTime $greatest,
        /** Penumbral phase (P1, P4). */
        public EclipsePhase $penumbral,
        /** Partial phase (U1, U4); null if there is none. */
        public ?EclipsePhase $partial,
        /** Totality (U2, U3); null if there is none. */
        public ?EclipsePhase $total,
        /** Fraction of the Moon's diameter in the umbra (negative: outside). */
        public float $umbralMagnitude,
        /** The same for the penumbra. */
        public float $penumbralMagnitude,
        public EclipseKind $kind,
        /** Saros series. */
        public int $saros,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->greatest),
            EclipsePhase::fromNative($n->penumbral),
            $n->has_partial !== 0 ? EclipsePhase::fromNative($n->partial) : null,
            $n->has_total !== 0 ? EclipsePhase::fromNative($n->total) : null,
            $n->umbral_magnitude,
            $n->penumbral_magnitude,
            EclipseKind::from($n->kind),
            $n->saros,
        );
    }
}
