<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** How deep the Moon is in the Earth's shadow at one moment. */
final readonly class LunarEclipseView
{
    public function __construct(
        /** Fraction of the Moon's diameter in the umbra (negative: outside). */
        public float $umbralMagnitude,
        /** The same for the penumbra. */
        public float $penumbralMagnitude,
        /** Distance from the centre of the shadow, degrees. */
        public float $separationDeg,
        public EclipseKind $kind,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            $n->umbral_magnitude,
            $n->penumbral_magnitude,
            $n->separation_deg,
            EclipseKind::from($n->kind),
        );
    }
}
