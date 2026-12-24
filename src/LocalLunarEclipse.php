<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** A lunar eclipse seen from one place. */
final readonly class LocalLunarEclipse
{
    public function __construct(
        /** The eclipse; its times are the same everywhere. */
        public LunarEclipse $eclipse,
        /** Moon's altitude at greatest eclipse, degrees. */
        public float $moonAltitudeDeg,
        /** Moonrise during the eclipse; null if there is none. */
        public ?Time $moonrise,
        /** Moonset during the eclipse; null if there is none. */
        public ?Time $moonset,
        /** True if the Moon is up at some moment of the eclipse. */
        public bool $isVisible,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            LunarEclipse::fromNative($n->eclipse),
            $n->moon_altitude_deg,
            $n->has_moonrise !== 0 ? Time::fromNative($n->moonrise) : null,
            $n->has_moonset !== 0 ? Time::fromNative($n->moonset) : null,
            $n->is_visible !== 0,
        );
    }
}
