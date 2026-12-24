<?php

// Written by tools/generate.py of astroeph-c: do not edit.

declare(strict_types=1);

namespace AstroEph;

/** The edges of the path of a total or annular eclipse at a moment. */
final readonly class PathLimits
{
    public function __construct(
        /** Northern limit, on the left of the shadow's motion; null if there is none. */
        public ?PathLimit $north,
        /** Southern limit, on the right; null if there is none. */
        public ?PathLimit $south,
        /** True where total, false where annular. */
        public bool $isTotal,
    ) {
    }

    /** @internal */
    public static function fromNative(\FFI\CData $n): self
    {
        return new self(
            $n->has_north !== 0 ? PathLimit::fromNative($n->north) : null,
            $n->has_south !== 0 ? PathLimit::fromNative($n->south) : null,
            $n->is_total !== 0,
        );
    }
}
