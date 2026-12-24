<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** A built-in star. */
final readonly class NamedStar
{
    public function __construct(
        /** Position and motion. */
        public Star $star,
        /** V magnitude. */
        public float $magnitude,
        /** Where the position comes from: StarCatalogue */
        public StarCatalogue $catalogue,
        /** IAU name, zero-terminated; empty if none. */
        public string $name,
        /**
         * Bayer, Flamsteed or other designation ("alpha Vir", "61 Cyg", "HD 2696"),
         * zero-terminated; empty if none.
         */
        public string $bayer,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            Star::fromNative($n->star),
            $n->magnitude,
            StarCatalogue::from($n->catalogue),
            \FFI::string($n->name),
            \FFI::string($n->bayer),
        );
    }
}
