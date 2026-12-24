<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** One of the 88 constellations. */
final readonly class Constellation
{
    public function __construct(
        /** Latin name, e.g. "Ophiuchus"; UTF-8, zero-terminated. */
        public string $name,
        /** The IAU's abbreviation, e.g. "Oph"; zero-terminated. */
        public string $abbreviation,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            \FFI::string($n->name),
            \FFI::string($n->abbreviation),
        );
    }
}
