<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** A solar eclipse, for the whole Earth. */
final readonly class SolarEclipse
{
    public function __construct(
        /** Greatest eclipse. */
        public EventTime $greatest,
        /** Begin and end anywhere on Earth. */
        public EclipsePhase $partial,
        /** Begin and end of the central line; null if there is none. */
        public ?EclipsePhase $centralLine,
        /** Distance of the shadow axis from the Earth's centre, Earth radii, positive north. */
        public float $gamma,
        /** Greatest magnitude. */
        public float $magnitude,
        public EclipseKind $kind,
        /** Saros series. */
        public int $saros,
        /** True if the shadow axis meets the Earth. */
        public bool $isCentral,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            EventTime::fromNative($n->greatest),
            EclipsePhase::fromNative($n->partial),
            $n->has_central_line !== 0 ? EclipsePhase::fromNative($n->central_line) : null,
            $n->gamma,
            $n->magnitude,
            EclipseKind::from($n->kind),
            $n->saros,
            $n->is_central !== 0,
        );
    }
}
